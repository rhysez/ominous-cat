# Distrobox development environment

At the moment my host machine runs Bazzite, which is an atomic distro. Due to this it is much easier to use a Distrobox container running Ubuntu to run the Symfony application, this also comes with the added benefit of being sandboxed away from the host.

The distrobox container shares the host's filesystem, so you can simply run the application from the container in the exact same way as you would on the host machine.

External services (such as databases, queues, caches) are done via docker containers, these are configured in the project's `compose.yaml`. You can these on the host by running `podman compose up -d` (Bazzite comes with a `podman` installation, so it is easier to just use this).

Once the Symfony application and external services are running, you should have:
- The external multi-container composition running (`ominous-cat`) containing the database and other services.
- The Ubuntu distrobox container, which is running the Symfony app.

On the host system, run `podman ps` to check that everything is running as expected.

### Alternative: Run everything in the distrobox container (my preferred way)
Instead of running the Symfony app in the distrobox container and docker services on the host, you could run this all in the container. To do this, you need to create a `docker` shell script in the container which executes `podman` on the host. Technically this means the services still run on the host, but they're just executed from inside the container.

Run this inside the distrobox container to create the `docker` command, which executes `podman` on the host machine:
```
sudo tee /usr/local/bin/docker >/dev/null <<'EOF'
#!/bin/sh
exec distrobox-host-exec podman "$@"
EOF
sudo chmod +x /usr/local/bin/docker
```

This script will run `exec distrobox-host-exec podman "$@"`, which runs podman on the host.

In the container, test that `docker --version` prints `podman version ...`. You should also check in the container that `docker compose version` prints the compose version.

Then you should be able to run `docker compose up -d` from inside of the distrobox container.

**Note**: If you're using a terminal which is integrated into your IDE, it's a good idea to run `distrobox-enter {container-name}` so that everything you do in that terminal happens via distrobox instead of the host. This saves you needing to use an external terminal for the distrobox stuff. If you're unsure of your container's name, run `distrobox ls`.

### PHP extensions
You'll need the `redis` and `amqp` PHP extensions for Redis and RabbitMQ. Run this in the distrobox container:
```
sudo apt install -y php8.4-redis php8.4-amqp
php -m | grep -E "redis|amqp"
```

You also might want `npm`:
```
curl -o- https://raw.githubusercontent.com/nvm-sh/nvm/master/install.sh | bash
source ~/.bashrc
nvm install --lts
node --version && npm --version
```
