# 1. Global ARGs (Only used to feed into the initial FROM statements)
ARG CADDY_VERSION

# --- BUILD STAGE ---
FROM caddy:${CADDY_VERSION}-builder AS builder

# Re-declare ARGs inside this stage so xcaddy can see them
ARG CADDY_VERSION
ARG CADDY_SECURITY_VERSION
ARG CADDY_L4_VERSION

RUN apk add --no-cache gcc musl-dev

RUN xcaddy build v${CADDY_VERSION} \
    --with github.com/greenpau/caddy-security@${CADDY_SECURITY_VERSION}
    # --with github.com/mholt/caddy-l4@${CADDY_L4_VERSION}

# --- FINAL STAGE ---
# Bring the global ARG down into the scope of this new stage
ARG CADDY_VERSION
FROM caddy:${CADDY_VERSION}-alpine

COPY --from=builder /usr/bin/caddy /usr/bin/caddy
COPY ./conf/Caddyfile /etc/caddy/Caddyfile
COPY ./conf/users.json /etc/caddy/users.json

# validate with dummy env vars to confirm config is valid
RUN \
  OAUTH_CLIENT_ID=dummyid \
  OAUTH_CLIENT_SECRET=dummysecret \
  JWT_SHARED_KEY=dummy-key \
  COMMANDER_IP=dummy-ip \
  caddy validate --config /etc/caddy/Caddyfile
