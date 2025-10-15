ARG RR_BASE_TAG=stable
FROM ghcr.io/jjakub-cz/rrunnr-kit:${RR_BASE_TAG}

WORKDIR /app

COPY app /app

EXPOSE 8080

HEALTHCHECK --interval=30s --timeout=10s --retries=3 \
  CMD curl -f http://127.0.0.1:8080/api/server/status || exit 1

  CMD ["rr", "serve", "-c", ".rr.yaml"]