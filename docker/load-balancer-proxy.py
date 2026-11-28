"""
Balanceador de Cargas Round-Robin (Reverse Proxy) para Clúster SIGE (Unidad 4)
Distribuye peticiones alternadamente entre SIGE-APP-NODE-01 (:8000) y SIGE-APP-NODE-02 (:8001)
con failover automático e inyección de cabeceras de auditoría X-Load-Balancer y X-Upstream-Node.
"""
import itertools
import urllib.request
import urllib.error
from http.server import BaseHTTPRequestHandler, ThreadingHTTPServer

UPSTREAM_NODES = [
    ("SIGE-APP-NODE-01", "http://127.0.0.1:8000"),
    ("SIGE-APP-NODE-02", "http://127.0.0.1:8001"),
]
node_cycle = itertools.cycle(UPSTREAM_NODES)

HOP_BY_HOP = {
    "connection", "keep-alive", "proxy-authenticate",
    "proxy-authorization", "te", "trailers", "transfer-encoding", "upgrade",
    "content-encoding", "content-length"
}


class LoadBalancerHandler(BaseHTTPRequestHandler):
    protocol_version = "HTTP/1.1"

    def do_GET(self):
        self._proxy_request("GET")

    def do_POST(self):
        self._proxy_request("POST")

    def do_PUT(self):
        self._proxy_request("PUT")

    def do_PATCH(self):
        self._proxy_request("PATCH")

    def do_DELETE(self):
        self._proxy_request("DELETE")

    def do_HEAD(self):
        self._proxy_request("HEAD")

    def _proxy_request(self, method: str):
        content_len = int(self.headers.get("Content-Length", 0))
        body = self.rfile.read(content_len) if content_len > 0 else None

        for _ in range(len(UPSTREAM_NODES)):
            node_name, base_url = next(node_cycle)
            target_url = f"{base_url}{self.path}"

            req_headers = {}
            for k, v in self.headers.items():
                if k.lower() not in HOP_BY_HOP:
                    req_headers[k] = v

            req_headers["X-Load-Balancer"] = "SIGE-Cluster-LB"
            req_headers["X-Upstream-Node"] = node_name
            req_headers["X-Forwarded-Proto"] = self.headers.get("X-Forwarded-Proto", "https")
            req_headers["X-Forwarded-Host"] = self.headers.get("Host", "localhost:8080")

            req = urllib.request.Request(target_url, data=body, headers=req_headers, method=method)

            try:
                class NoRedirect(urllib.request.HTTPRedirectHandler):
                    def redirect_request(self, req, fp, code, msg, headers, newurl):
                        return None

                opener = urllib.request.build_opener(NoRedirect)
                with opener.open(req, timeout=20) as resp:
                    resp_body = resp.read()
                    self.send_response(resp.status)
                    for hk, hv in resp.getheaders():
                        if hk.lower() not in HOP_BY_HOP:
                            self.send_header(hk, hv)
                    self.send_header("X-Load-Balancer", "SIGE-Cluster-LB")
                    self.send_header("X-Upstream-Node", node_name)
                    self.send_header("Content-Length", str(len(resp_body)))
                    self.end_headers()
                    if method != "HEAD":
                        self.wfile.write(resp_body)
                    return
            except urllib.error.HTTPError as e:
                resp_body = e.read()
                self.send_response(e.code)
                for hk, hv in e.headers.items():
                    if hk.lower() not in HOP_BY_HOP:
                        self.send_header(hk, hv)
                self.send_header("X-Load-Balancer", "SIGE-Cluster-LB")
                self.send_header("X-Upstream-Node", node_name)
                self.send_header("Content-Length", str(len(resp_body)))
                self.end_headers()
                if method != "HEAD":
                    self.wfile.write(resp_body)
                return
            except Exception:
                continue

        msg = b"502 Bad Gateway - Ningun nodo de aplicacion disponible"
        self.send_response(502)
        self.send_header("Content-Type", "text/plain; charset=utf-8")
        self.send_header("Content-Length", str(len(msg)))
        self.end_headers()
        self.wfile.write(msg)


if __name__ == "__main__":
    server = ThreadingHTTPServer(("127.0.0.1", 8080), LoadBalancerHandler)
    print("SIGE Round-Robin Load Balancer listening on http://127.0.0.1:8080 -> [:8000, :8001]", flush=True)
    server.serve_forever()
