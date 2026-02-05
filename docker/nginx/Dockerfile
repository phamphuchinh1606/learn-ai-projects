FROM nginx:1.29.4-alpine
LABEL authors="learn_docker_dev"

# Run foreground in container
ENV ENTRYKIT_VERSION 0.4.0
ENV TZ Asia/Tokyo

WORKDIR /

RUN apk add --no-cache openssl \
  && wget https://github.com/progrium/entrykit/releases/download/v${ENTRYKIT_VERSION}/entrykit_${ENTRYKIT_VERSION}_Linux_x86_64.tgz \
  && tar -xvzf entrykit_${ENTRYKIT_VERSION}_Linux_x86_64.tgz \
  && rm entrykit_${ENTRYKIT_VERSION}_Linux_x86_64.tgz \
  && mv entrykit /bin/entrykit \
  && chmod +x /bin/entrykit \
  && entrykit --symlink

RUN rm /etc/nginx/conf.d/*
COPY ./etc/nginx/nginx.conf.tmpl /etc/nginx/
COPY ./etc/nginx/conf.d/ /etc/nginx/conf.d/

ENTRYPOINT [ \
  "render", \
      "/etc/nginx/nginx.conf", \
      "/etc/nginx/conf.d/vhost.conf", \
      "--" \
]

CMD ["nginx", "-g", "daemon off;"]