# Use MySQL 8.4 as base image
FROM mysql:8.4

# Install Vietnamese Locale on Oracle Linux (MySQL 8.4 Base)
# Note: Do not use apt-get, use microdnf
RUN microdnf update && \
    microdnf install -y glibc-langpack-vi && \
    microdnf clean all

# Setting environmental variables for Vietnamese locale
ENV LANG=vi_VN.UTF-8
ENV LANGUAGE=vi_VN:en
ENV LC_ALL=vi_VN.UTF-8

# Copy the custom MySQL configuration file
COPY ./docker/mysql/conf.d/custom.cnf /etc/mysql/conf.d/custom.cnf

# Ensure proper permissions (MySQL 8 is very strict about configuration file permissions)
RUN chmod 644 /etc/mysql/conf.d/custom.cnf

# Expose MySQL port
EXPOSE 3306

# Default command
CMD ["mysqld"]
