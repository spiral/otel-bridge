# Changelog

## [2.1.3](https://github.com/spiral/otel-bridge/compare/2.1.2...2.1.3) (2027-01-02)


### Dependencies

* allow open-telemetry/sdk 1.20-1.21 ([26242f7](https://github.com/spiral/otel-bridge/commit/26242f74fa34a732a6abc41ee6ca39f594cd7e99))

## [2.1.2](https://github.com/spiral/otel-bridge/compare/2.1.1...2.1.2) (2026-12-09)


### Bug Fixes

* pick the remote parent deterministically when a header comes in several letter cases ([#60](https://github.com/spiral/otel-bridge/issues/60)) ([16ff371](https://github.com/spiral/otel-bridge/commit/16ff371d3f3200b04e3c63035261bae7ab7ad6b6))


### Dependencies

* conflict with open-telemetry/opentelemetry-auto-psr18 1.5 and above ([#61](https://github.com/spiral/otel-bridge/issues/61)) ([00ff909](https://github.com/spiral/otel-bridge/commit/00ff9096ec552e5c803e7e1cdb5152145b68d225))

## [2.1.1](https://github.com/spiral/otel-bridge/compare/2.1.0...2.1.1) (2026-12-06)


### Dependencies

* allow open-telemetry/sdk 1.16-1.19 ([#58](https://github.com/spiral/otel-bridge/issues/58)) ([d8b39ce](https://github.com/spiral/otel-bridge/commit/d8b39cea731cdf65558ec68f55291ffabe92a04d))

## [2.1.0](https://github.com/spiral/otel-bridge/compare/2.0.0...2.1.0) (2026-11-30)


### Features

* give CurrentSpan the spans only OpenTelemetry knows of ([#53](https://github.com/spiral/otel-bridge/issues/53)) ([e56974d](https://github.com/spiral/otel-bridge/commit/e56974df52c8dccd59462a708ab6501ec234d6cc))


### Documentation

* link the Codecov badge to the 2.x tree ([#54](https://github.com/spiral/otel-bridge/issues/54)) ([c5b13f2](https://github.com/spiral/otel-bridge/commit/c5b13f20aaec26ebc8b70ffb644693dda29b048a))
* list auto-instrumentation packages and how to disable them ([#50](https://github.com/spiral/otel-bridge/issues/50)) ([cfce3e5](https://github.com/spiral/otel-bridge/commit/cfce3e5abf814c57a88ac3d08ee1db4dd2fac9ee))


### Dependencies

* drop the unused spiral/events requirement ([#56](https://github.com/spiral/otel-bridge/issues/56)) ([797f1df](https://github.com/spiral/otel-bridge/commit/797f1df8e17bd7315405f42e31d74f10c8549c1d))

## [2.0.0](https://github.com/spiral/otel-bridge/compare/1.3.0...2.0.0) (2026-10-27)


### ⚠ BREAKING CHANGES

* the instrumentation scope is `spiral/otel-bridge` with the package version, not OTEL_SERVICE_NAME. The propagator follows OTEL_PROPAGATORS (default tracecontext,baggage) and is a singleton. The provider and propagator are registered in Globals at boot, or taken from Globals with OTEL_PHP_AUTOLOAD_ENABLED=true. Integer and unknown status codes no longer export Ok, and a throwing callback exports Error. getContext() returns the span running where it is called and leaves baggage out once the traces have ended. OpenTelemetryBootloader::initTraceProvider() takes the span processor from the container. open-telemetry/sdk >=1.9 <1.16, api ^1.7, context ^1.4 and tbachert/spi ^1.0.5 are required; opentelemetry-auto-psr15 outside 1.0.6-1.3 conflicts. The release-please manifest moved to resources/version.json.

### Features

* integrate with ext-opentelemetry; fix [#17](https://github.com/spiral/otel-bridge/issues/17), [#18](https://github.com/spiral/otel-bridge/issues/18), [#19](https://github.com/spiral/otel-bridge/issues/19) ([#41](https://github.com/spiral/otel-bridge/issues/41)) ([74d0399](https://github.com/spiral/otel-bridge/commit/74d03994e5dcf62c4afce8575ea73b04bc3096da))


### Documentation

* fix the badges, the config file and the upgrade notes ([#48](https://github.com/spiral/otel-bridge/issues/48)) ([c5c5e6b](https://github.com/spiral/otel-bridge/commit/c5c5e6b7674ca11edc34ed6ce94594ec85f65b87))


### Dependencies

* require spiral packages ^3.18 ([#47](https://github.com/spiral/otel-bridge/issues/47)) ([63f5c83](https://github.com/spiral/otel-bridge/commit/63f5c8364c3d2eb25b731330a89f4ab492c91c0d))

## [1.3.0](https://github.com/spiral/otel-bridge/compare/1.2.3...1.3.0) (2026-10-16)


### Features

* require PHP 8.2 ([50b7660](https://github.com/spiral/otel-bridge/commit/50b7660aab8bafe62547bf1e517d7a75bd2d07af))


### Bug Fixes

* combine repeated tracestate header fields into one list ([#32](https://github.com/spiral/otel-bridge/issues/32)) ([77555ea](https://github.com/spiral/otel-bridge/commit/77555ea841b99f7b2fdc572886b025f83f6ad77f))
* conflict with open-telemetry/sem-conv below 1.22 ([6f86815](https://github.com/spiral/otel-bridge/commit/6f86815f6707bdd640641a4e3781b2c174b0c34c))
* encode structured attribute values as the OTel spec prescribes ([#31](https://github.com/spiral/otel-bridge/issues/31)) ([1831759](https://github.com/spiral/otel-bridge/commit/1831759d77d383712780e601db63b132c9b8156c))
* honour OTEL_SDK_DISABLED and OTEL_TRACES_SAMPLER ([#33](https://github.com/spiral/otel-bridge/issues/33)) ([38c9532](https://github.com/spiral/otel-bridge/commit/38c95323ac38c68dcc3d925847ae88530024246b))
* keep one tracer stack and flush it on finalize ([#10](https://github.com/spiral/otel-bridge/issues/10)) ([#36](https://github.com/spiral/otel-bridge/issues/36)) ([664d1db](https://github.com/spiral/otel-bridge/commit/664d1dbe44c4a2f6f8d62bd7d84579e2ac721255))
* make OTEL_TRACES_EXPORTER=none silent and keep exporter errors out of flush and shutdown ([#30](https://github.com/spiral/otel-bridge/issues/30)) ([a548ad5](https://github.com/spiral/otel-bridge/commit/a548ad5ed96293f2325ddc4987b0af5e4a6d3348))
* nest spans under the active span when a remote parent is present ([#16](https://github.com/spiral/otel-bridge/issues/16)) ([#40](https://github.com/spiral/otel-bridge/issues/40)) ([4e7f441](https://github.com/spiral/otel-bridge/commit/4e7f441c04dae857c6fe4b2f70f724a6c6721982))


### Documentation

* rewrite README with installation, configuration and badges ([a7ba0bc](https://github.com/spiral/otel-bridge/commit/a7ba0bceee172154137527e85840039673593b8d))


### Dependencies

* require open-telemetry/api ^1.1 and open-telemetry/sdk ^1.3 ([09cc1e6](https://github.com/spiral/otel-bridge/commit/09cc1e604572ed7eb1f9244f4b1689c78667aec1))


### Code Refactoring

* fix psalm issues and drop the baseline ([c67347b](https://github.com/spiral/otel-bridge/commit/c67347b9426039ae801f26993fe66b26c240bdd4))
