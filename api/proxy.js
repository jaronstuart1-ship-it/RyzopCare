const https = require("node:https");

const hopByHopHeaders = new Set([
    "connection",
    "keep-alive",
    "proxy-authenticate",
    "proxy-authorization",
    "te",
    "trailer",
    "transfer-encoding",
    "upgrade",
]);

function withoutHopByHopHeaders(headers) {
    const result = { ...headers };
    for (const name of hopByHopHeaders) delete result[name];
    delete result.host;
    return result;
}

module.exports = (req, res) => {
    let backend;
    try {
        backend = new URL(process.env.RENDER_BACKEND_URL);
    } catch {
        res.statusCode = 500;
        res.end(
            "Vercel is missing RENDER_BACKEND_URL. Set it in Project Settings > Environment Variables to your Render web service URL, then redeploy.",
        );
        return;
    }

    if (backend.protocol !== "https:" || backend.username || backend.password) {
        res.statusCode = 500;
        res.end("RENDER_BACKEND_URL must be an HTTPS URL without credentials.");
        return;
    }

    const incoming = new URL(req.url, "https://vercel.invalid");
    const path = incoming.searchParams.get("__proxy_path") || "";
    if (path.split("/").some((part) => part === "." || part === "..")) {
        res.statusCode = 400;
        res.end("Invalid request path.");
        return;
    }

    incoming.searchParams.delete("__proxy_path");
    backend.pathname = `/${path.replace(/^\/+/, "")}`;
    backend.search = incoming.searchParams.toString();

    const headers = withoutHopByHopHeaders(req.headers);
    headers["x-forwarded-host"] = req.headers.host || "";
    headers["x-forwarded-proto"] = "https";

    const upstream = https.request(
        backend,
        { method: req.method, headers },
        (response) => {
            res.writeHead(
                response.statusCode || 502,
                withoutHopByHopHeaders(response.headers),
            );
            response.pipe(res);
        },
    );

    upstream.setTimeout(55000, () => {
        upstream.destroy(new Error("Render backend request timed out."));
    });
    upstream.on("error", (error) => {
        console.error("Render proxy request failed:", error.message);
        if (!res.headersSent) {
            res.statusCode = 502;
            res.end("The Render backend is unavailable.");
        } else {
            res.destroy(error);
        }
    });

    req.pipe(upstream);
};

module.exports.config = {
    api: {
        bodyParser: false,
    },
};
