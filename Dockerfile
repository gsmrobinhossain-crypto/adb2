FROM node:20-alpine

WORKDIR /app
COPY railway-backend/package.json ./
COPY railway-backend/src/ ./src/

ENV NODE_ENV=production
ENV NODE_OPTIONS=--max-old-space-size=192
USER node

EXPOSE 8080

HEALTHCHECK --interval=30s --timeout=5s --start-period=10s --retries=3 \
  CMD wget -qO- "http://127.0.0.1:${PORT:-8080}/health" || exit 1

CMD ["node", "src/index.js"]
