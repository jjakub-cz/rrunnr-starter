# rrunnr-starter

<img align="right" width="200px" src="https://github.com/jjakub-cz/rrunnr-kit/raw/main/docs/rrunnr-kit.png">

GitHub "template" project over **rrunnr-kit** to speed things up.

[![License: MIT](https://img.shields.io/badge/license-MIT-green.svg)](./LICENSE)
[![rrunnr-kit](https://img.shields.io/badge/rrunnr--kit-blue?label=GitHub)](https://github.com/jjakub-cz/rrunnr-kit/pkgs/container/rrunnr-kit)
[![Docker](https://img.shields.io/badge/container-GHCR.io-orange.svg?label=rrunnr-kit)](https://github.com/jjakub-cz/rrunnr-kit/pkgs/container/rrunnr-kit)

The reason fot this project to exist is to have one simple repository to _git clone_ and focus mainly on development of particular application. That way we don't have to focus on all of the aspects of implementing RoadRunner server in its's full scale.

---

### 🧱 Overview

**rrunnr-kit** is a fully functional, production-ready foundation for PHP API services built on top of [RoadRunner].
It provides a clean structure and lightweight utilities for async processing and basic cron orchestration.

---

### ⚡ Quickstart

After clonning this repo you have two options for building it.

1. Building it directly using Dockerfile:

    Notice argument `RR_BASE_TAG`. This one defaults to _stable_ but you can choose from one that's more suited to your needs from main repository of _rrunnr-kit_.

    ```bash
    docker build -t rrunnr-starter:local --build-arg RR_BASE_TAG=latest -f docker/Dockerfile .
    ```

    ... and finaly run:
    ```bash
    docker run -p 8080:8080 --env-file docker/.env.example --name rrunnr-starter rrunnr-starter:local
    ```

2. Using compose file.

    ```bash
    docker compose -f docker/compose.yaml up
    ```

In any case you should pay attention to `docker/.env.example` and make proper adjustments.

---

### 📚 Documentation

For full documentation please refer to main repository at [rrunnr-kit »](https://github.com/jjakub-cz/rrunnr-kit) and specific tagged version.


---

### 🧾 License

MIT — see [`LICENSE`](./LICENSE).