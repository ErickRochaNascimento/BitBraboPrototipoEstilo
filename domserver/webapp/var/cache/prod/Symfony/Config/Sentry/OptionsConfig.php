<?php

namespace Symfony\Config\Sentry;

use Symfony\Component\Config\Loader\ParamConfigurator;
use Symfony\Component\Config\Definition\Exception\InvalidConfigurationException;

/**
 * This class is automatically generated to help in creating a config.
 */
class OptionsConfig 
{
    private $integrations;
    private $defaultIntegrations;
    private $prefixes;
    private $sampleRate;
    private $enableTracing;
    private $tracesSampleRate;
    private $tracesSampler;
    private $profilesSampleRate;
    private $attachStacktrace;
    private $attachMetricCodeLocations;
    private $contextLines;
    private $environment;
    private $logger;
    private $spotlight;
    private $spotlightUrl;
    private $release;
    private $serverName;
    private $ignoreExceptions;
    private $ignoreTransactions;
    private $beforeSend;
    private $beforeSendTransaction;
    private $beforeSendCheckIn;
    private $beforeSendMetrics;
    private $tracePropagationTargets;
    private $tags;
    private $errorTypes;
    private $maxBreadcrumbs;
    private $beforeBreadcrumb;
    private $inAppExclude;
    private $inAppInclude;
    private $sendDefaultPii;
    private $maxValueLength;
    private $transport;
    private $httpClient;
    private $httpProxy;
    private $httpProxyAuthentication;
    private $httpConnectTimeout;
    private $httpTimeout;
    private $httpSslVerifyPeer;
    private $httpCompression;
    private $captureSilencedErrors;
    private $maxRequestBodySize;
    private $classSerializers;
    private $_usedProperties = [];

    /**
     * @param ParamConfigurator|list<ParamConfigurator|mixed> $value
     *
     * @return $this
     */
    public function integrations(ParamConfigurator|array $value): static
    {
        $this->_usedProperties['integrations'] = true;
        $this->integrations = $value;

        return $this;
    }

    /**
     * @default null
     * @param ParamConfigurator|bool $value
     * @return $this
     */
    public function defaultIntegrations($value): static
    {
        $this->_usedProperties['defaultIntegrations'] = true;
        $this->defaultIntegrations = $value;

        return $this;
    }

    /**
     * @param ParamConfigurator|list<ParamConfigurator|mixed> $value
     *
     * @return $this
     */
    public function prefixes(ParamConfigurator|array $value): static
    {
        $this->_usedProperties['prefixes'] = true;
        $this->prefixes = $value;

        return $this;
    }

    /**
     * The sampling factor to apply to events. A value of 0 will deny sending any event, and a value of 1 will send all events.
     * @default null
     * @param ParamConfigurator|float $value
     * @return $this
     */
    public function sampleRate($value): static
    {
        $this->_usedProperties['sampleRate'] = true;
        $this->sampleRate = $value;

        return $this;
    }

    /**
     * @default null
     * @param ParamConfigurator|bool $value
     * @return $this
     */
    public function enableTracing($value): static
    {
        $this->_usedProperties['enableTracing'] = true;
        $this->enableTracing = $value;

        return $this;
    }

    /**
     * The sampling factor to apply to transactions. A value of 0 will deny sending any transaction, and a value of 1 will send all transactions.
     * @default null
     * @param ParamConfigurator|float $value
     * @return $this
     */
    public function tracesSampleRate($value): static
    {
        $this->_usedProperties['tracesSampleRate'] = true;
        $this->tracesSampleRate = $value;

        return $this;
    }

    /**
     * @default null
     * @param ParamConfigurator|mixed $value
     * @return $this
     */
    public function tracesSampler($value): static
    {
        $this->_usedProperties['tracesSampler'] = true;
        $this->tracesSampler = $value;

        return $this;
    }

    /**
     * The sampling factor to apply to profiles. A value of 0 will deny sending any profiles, and a value of 1 will send all profiles. Profiles are sampled in relation to traces_sample_rate
     * @default null
     * @param ParamConfigurator|float $value
     * @return $this
     */
    public function profilesSampleRate($value): static
    {
        $this->_usedProperties['profilesSampleRate'] = true;
        $this->profilesSampleRate = $value;

        return $this;
    }

    /**
     * @default null
     * @param ParamConfigurator|bool $value
     * @return $this
     */
    public function attachStacktrace($value): static
    {
        $this->_usedProperties['attachStacktrace'] = true;
        $this->attachStacktrace = $value;

        return $this;
    }

    /**
     * @default null
     * @param ParamConfigurator|bool $value
     * @return $this
     */
    public function attachMetricCodeLocations($value): static
    {
        $this->_usedProperties['attachMetricCodeLocations'] = true;
        $this->attachMetricCodeLocations = $value;

        return $this;
    }

    /**
     * @default null
     * @param ParamConfigurator|int $value
     * @return $this
     */
    public function contextLines($value): static
    {
        $this->_usedProperties['contextLines'] = true;
        $this->contextLines = $value;

        return $this;
    }

    /**
     * @default '%kernel.environment%'
     * @param ParamConfigurator|mixed $value
     * @return $this
     */
    public function environment($value): static
    {
        $this->_usedProperties['environment'] = true;
        $this->environment = $value;

        return $this;
    }

    /**
     * @default null
     * @param ParamConfigurator|mixed $value
     * @return $this
     */
    public function logger($value): static
    {
        $this->_usedProperties['logger'] = true;
        $this->logger = $value;

        return $this;
    }

    /**
     * @default null
     * @param ParamConfigurator|bool $value
     * @return $this
     */
    public function spotlight($value): static
    {
        $this->_usedProperties['spotlight'] = true;
        $this->spotlight = $value;

        return $this;
    }

    /**
     * @default null
     * @param ParamConfigurator|mixed $value
     * @return $this
     */
    public function spotlightUrl($value): static
    {
        $this->_usedProperties['spotlightUrl'] = true;
        $this->spotlightUrl = $value;

        return $this;
    }

    /**
     * @default '%env(default::SENTRY_RELEASE)%'
     * @param ParamConfigurator|mixed $value
     * @return $this
     */
    public function release($value): static
    {
        $this->_usedProperties['release'] = true;
        $this->release = $value;

        return $this;
    }

    /**
     * @default null
     * @param ParamConfigurator|mixed $value
     * @return $this
     */
    public function serverName($value): static
    {
        $this->_usedProperties['serverName'] = true;
        $this->serverName = $value;

        return $this;
    }

    /**
     * @param ParamConfigurator|list<ParamConfigurator|mixed>|mixed $value
     *
     * @return $this
     */
    public function ignoreExceptions(mixed $value): static
    {
        $this->_usedProperties['ignoreExceptions'] = true;
        $this->ignoreExceptions = $value;

        return $this;
    }

    /**
     * @param ParamConfigurator|list<ParamConfigurator|mixed>|mixed $value
     *
     * @return $this
     */
    public function ignoreTransactions(mixed $value): static
    {
        $this->_usedProperties['ignoreTransactions'] = true;
        $this->ignoreTransactions = $value;

        return $this;
    }

    /**
     * @default null
     * @param ParamConfigurator|mixed $value
     * @return $this
     */
    public function beforeSend($value): static
    {
        $this->_usedProperties['beforeSend'] = true;
        $this->beforeSend = $value;

        return $this;
    }

    /**
     * @default null
     * @param ParamConfigurator|mixed $value
     * @return $this
     */
    public function beforeSendTransaction($value): static
    {
        $this->_usedProperties['beforeSendTransaction'] = true;
        $this->beforeSendTransaction = $value;

        return $this;
    }

    /**
     * @default null
     * @param ParamConfigurator|mixed $value
     * @return $this
     */
    public function beforeSendCheckIn($value): static
    {
        $this->_usedProperties['beforeSendCheckIn'] = true;
        $this->beforeSendCheckIn = $value;

        return $this;
    }

    /**
     * @default null
     * @param ParamConfigurator|mixed $value
     * @return $this
     */
    public function beforeSendMetrics($value): static
    {
        $this->_usedProperties['beforeSendMetrics'] = true;
        $this->beforeSendMetrics = $value;

        return $this;
    }

    /**
     * @default null
     * @param ParamConfigurator|mixed $value
     *
     * @return $this
     */
    public function tracePropagationTargets(mixed $value): static
    {
        $this->_usedProperties['tracePropagationTargets'] = true;
        $this->tracePropagationTargets = $value;

        return $this;
    }

    /**
     * @return $this
     */
    public function tag(string $name, mixed $value): static
    {
        $this->_usedProperties['tags'] = true;
        $this->tags[$name] = $value;

        return $this;
    }

    /**
     * @default null
     * @param ParamConfigurator|mixed $value
     * @return $this
     */
    public function errorTypes($value): static
    {
        $this->_usedProperties['errorTypes'] = true;
        $this->errorTypes = $value;

        return $this;
    }

    /**
     * @default null
     * @param ParamConfigurator|int $value
     * @return $this
     */
    public function maxBreadcrumbs($value): static
    {
        $this->_usedProperties['maxBreadcrumbs'] = true;
        $this->maxBreadcrumbs = $value;

        return $this;
    }

    /**
     * @default null
     * @param ParamConfigurator|mixed $value
     *
     * @return $this
     */
    public function beforeBreadcrumb(mixed $value): static
    {
        $this->_usedProperties['beforeBreadcrumb'] = true;
        $this->beforeBreadcrumb = $value;

        return $this;
    }

    /**
     * @param ParamConfigurator|list<ParamConfigurator|mixed>|mixed $value
     *
     * @return $this
     */
    public function inAppExclude(mixed $value): static
    {
        $this->_usedProperties['inAppExclude'] = true;
        $this->inAppExclude = $value;

        return $this;
    }

    /**
     * @param ParamConfigurator|list<ParamConfigurator|mixed>|mixed $value
     *
     * @return $this
     */
    public function inAppInclude(mixed $value): static
    {
        $this->_usedProperties['inAppInclude'] = true;
        $this->inAppInclude = $value;

        return $this;
    }

    /**
     * @default null
     * @param ParamConfigurator|bool $value
     * @return $this
     */
    public function sendDefaultPii($value): static
    {
        $this->_usedProperties['sendDefaultPii'] = true;
        $this->sendDefaultPii = $value;

        return $this;
    }

    /**
     * @default null
     * @param ParamConfigurator|int $value
     * @return $this
     */
    public function maxValueLength($value): static
    {
        $this->_usedProperties['maxValueLength'] = true;
        $this->maxValueLength = $value;

        return $this;
    }

    /**
     * @default null
     * @param ParamConfigurator|mixed $value
     * @return $this
     */
    public function transport($value): static
    {
        $this->_usedProperties['transport'] = true;
        $this->transport = $value;

        return $this;
    }

    /**
     * @default null
     * @param ParamConfigurator|mixed $value
     * @return $this
     */
    public function httpClient($value): static
    {
        $this->_usedProperties['httpClient'] = true;
        $this->httpClient = $value;

        return $this;
    }

    /**
     * @default null
     * @param ParamConfigurator|mixed $value
     * @return $this
     */
    public function httpProxy($value): static
    {
        $this->_usedProperties['httpProxy'] = true;
        $this->httpProxy = $value;

        return $this;
    }

    /**
     * @default null
     * @param ParamConfigurator|mixed $value
     * @return $this
     */
    public function httpProxyAuthentication($value): static
    {
        $this->_usedProperties['httpProxyAuthentication'] = true;
        $this->httpProxyAuthentication = $value;

        return $this;
    }

    /**
     * The maximum number of seconds to wait while trying to connect to a server. It works only when using the default transport.
     * @default null
     * @param ParamConfigurator|float $value
     * @return $this
     */
    public function httpConnectTimeout($value): static
    {
        $this->_usedProperties['httpConnectTimeout'] = true;
        $this->httpConnectTimeout = $value;

        return $this;
    }

    /**
     * The maximum execution time for the request+response as a whole. It works only when using the default transport.
     * @default null
     * @param ParamConfigurator|float $value
     * @return $this
     */
    public function httpTimeout($value): static
    {
        $this->_usedProperties['httpTimeout'] = true;
        $this->httpTimeout = $value;

        return $this;
    }

    /**
     * @default null
     * @param ParamConfigurator|bool $value
     * @return $this
     */
    public function httpSslVerifyPeer($value): static
    {
        $this->_usedProperties['httpSslVerifyPeer'] = true;
        $this->httpSslVerifyPeer = $value;

        return $this;
    }

    /**
     * @default null
     * @param ParamConfigurator|bool $value
     * @return $this
     */
    public function httpCompression($value): static
    {
        $this->_usedProperties['httpCompression'] = true;
        $this->httpCompression = $value;

        return $this;
    }

    /**
     * @default null
     * @param ParamConfigurator|bool $value
     * @return $this
     */
    public function captureSilencedErrors($value): static
    {
        $this->_usedProperties['captureSilencedErrors'] = true;
        $this->captureSilencedErrors = $value;

        return $this;
    }

    /**
     * @default null
     * @param ParamConfigurator|'none'|'small'|'medium'|'always' $value
     * @return $this
     */
    public function maxRequestBodySize($value): static
    {
        $this->_usedProperties['maxRequestBodySize'] = true;
        $this->maxRequestBodySize = $value;

        return $this;
    }

    /**
     * @return $this
     */
    public function classSerializer(string $class, mixed $value): static
    {
        $this->_usedProperties['classSerializers'] = true;
        $this->classSerializers[$class] = $value;

        return $this;
    }

    public function __construct(array $value = [])
    {
        if (array_key_exists('integrations', $value)) {
            $this->_usedProperties['integrations'] = true;
            $this->integrations = $value['integrations'];
            unset($value['integrations']);
        }

        if (array_key_exists('default_integrations', $value)) {
            $this->_usedProperties['defaultIntegrations'] = true;
            $this->defaultIntegrations = $value['default_integrations'];
            unset($value['default_integrations']);
        }

        if (array_key_exists('prefixes', $value)) {
            $this->_usedProperties['prefixes'] = true;
            $this->prefixes = $value['prefixes'];
            unset($value['prefixes']);
        }

        if (array_key_exists('sample_rate', $value)) {
            $this->_usedProperties['sampleRate'] = true;
            $this->sampleRate = $value['sample_rate'];
            unset($value['sample_rate']);
        }

        if (array_key_exists('enable_tracing', $value)) {
            $this->_usedProperties['enableTracing'] = true;
            $this->enableTracing = $value['enable_tracing'];
            unset($value['enable_tracing']);
        }

        if (array_key_exists('traces_sample_rate', $value)) {
            $this->_usedProperties['tracesSampleRate'] = true;
            $this->tracesSampleRate = $value['traces_sample_rate'];
            unset($value['traces_sample_rate']);
        }

        if (array_key_exists('traces_sampler', $value)) {
            $this->_usedProperties['tracesSampler'] = true;
            $this->tracesSampler = $value['traces_sampler'];
            unset($value['traces_sampler']);
        }

        if (array_key_exists('profiles_sample_rate', $value)) {
            $this->_usedProperties['profilesSampleRate'] = true;
            $this->profilesSampleRate = $value['profiles_sample_rate'];
            unset($value['profiles_sample_rate']);
        }

        if (array_key_exists('attach_stacktrace', $value)) {
            $this->_usedProperties['attachStacktrace'] = true;
            $this->attachStacktrace = $value['attach_stacktrace'];
            unset($value['attach_stacktrace']);
        }

        if (array_key_exists('attach_metric_code_locations', $value)) {
            $this->_usedProperties['attachMetricCodeLocations'] = true;
            $this->attachMetricCodeLocations = $value['attach_metric_code_locations'];
            unset($value['attach_metric_code_locations']);
        }

        if (array_key_exists('context_lines', $value)) {
            $this->_usedProperties['contextLines'] = true;
            $this->contextLines = $value['context_lines'];
            unset($value['context_lines']);
        }

        if (array_key_exists('environment', $value)) {
            $this->_usedProperties['environment'] = true;
            $this->environment = $value['environment'];
            unset($value['environment']);
        }

        if (array_key_exists('logger', $value)) {
            $this->_usedProperties['logger'] = true;
            $this->logger = $value['logger'];
            unset($value['logger']);
        }

        if (array_key_exists('spotlight', $value)) {
            $this->_usedProperties['spotlight'] = true;
            $this->spotlight = $value['spotlight'];
            unset($value['spotlight']);
        }

        if (array_key_exists('spotlight_url', $value)) {
            $this->_usedProperties['spotlightUrl'] = true;
            $this->spotlightUrl = $value['spotlight_url'];
            unset($value['spotlight_url']);
        }

        if (array_key_exists('release', $value)) {
            $this->_usedProperties['release'] = true;
            $this->release = $value['release'];
            unset($value['release']);
        }

        if (array_key_exists('server_name', $value)) {
            $this->_usedProperties['serverName'] = true;
            $this->serverName = $value['server_name'];
            unset($value['server_name']);
        }

        if (array_key_exists('ignore_exceptions', $value)) {
            $this->_usedProperties['ignoreExceptions'] = true;
            $this->ignoreExceptions = $value['ignore_exceptions'];
            unset($value['ignore_exceptions']);
        }

        if (array_key_exists('ignore_transactions', $value)) {
            $this->_usedProperties['ignoreTransactions'] = true;
            $this->ignoreTransactions = $value['ignore_transactions'];
            unset($value['ignore_transactions']);
        }

        if (array_key_exists('before_send', $value)) {
            $this->_usedProperties['beforeSend'] = true;
            $this->beforeSend = $value['before_send'];
            unset($value['before_send']);
        }

        if (array_key_exists('before_send_transaction', $value)) {
            $this->_usedProperties['beforeSendTransaction'] = true;
            $this->beforeSendTransaction = $value['before_send_transaction'];
            unset($value['before_send_transaction']);
        }

        if (array_key_exists('before_send_check_in', $value)) {
            $this->_usedProperties['beforeSendCheckIn'] = true;
            $this->beforeSendCheckIn = $value['before_send_check_in'];
            unset($value['before_send_check_in']);
        }

        if (array_key_exists('before_send_metrics', $value)) {
            $this->_usedProperties['beforeSendMetrics'] = true;
            $this->beforeSendMetrics = $value['before_send_metrics'];
            unset($value['before_send_metrics']);
        }

        if (array_key_exists('trace_propagation_targets', $value)) {
            $this->_usedProperties['tracePropagationTargets'] = true;
            $this->tracePropagationTargets = $value['trace_propagation_targets'];
            unset($value['trace_propagation_targets']);
        }

        if (array_key_exists('tags', $value)) {
            $this->_usedProperties['tags'] = true;
            $this->tags = $value['tags'];
            unset($value['tags']);
        }

        if (array_key_exists('error_types', $value)) {
            $this->_usedProperties['errorTypes'] = true;
            $this->errorTypes = $value['error_types'];
            unset($value['error_types']);
        }

        if (array_key_exists('max_breadcrumbs', $value)) {
            $this->_usedProperties['maxBreadcrumbs'] = true;
            $this->maxBreadcrumbs = $value['max_breadcrumbs'];
            unset($value['max_breadcrumbs']);
        }

        if (array_key_exists('before_breadcrumb', $value)) {
            $this->_usedProperties['beforeBreadcrumb'] = true;
            $this->beforeBreadcrumb = $value['before_breadcrumb'];
            unset($value['before_breadcrumb']);
        }

        if (array_key_exists('in_app_exclude', $value)) {
            $this->_usedProperties['inAppExclude'] = true;
            $this->inAppExclude = $value['in_app_exclude'];
            unset($value['in_app_exclude']);
        }

        if (array_key_exists('in_app_include', $value)) {
            $this->_usedProperties['inAppInclude'] = true;
            $this->inAppInclude = $value['in_app_include'];
            unset($value['in_app_include']);
        }

        if (array_key_exists('send_default_pii', $value)) {
            $this->_usedProperties['sendDefaultPii'] = true;
            $this->sendDefaultPii = $value['send_default_pii'];
            unset($value['send_default_pii']);
        }

        if (array_key_exists('max_value_length', $value)) {
            $this->_usedProperties['maxValueLength'] = true;
            $this->maxValueLength = $value['max_value_length'];
            unset($value['max_value_length']);
        }

        if (array_key_exists('transport', $value)) {
            $this->_usedProperties['transport'] = true;
            $this->transport = $value['transport'];
            unset($value['transport']);
        }

        if (array_key_exists('http_client', $value)) {
            $this->_usedProperties['httpClient'] = true;
            $this->httpClient = $value['http_client'];
            unset($value['http_client']);
        }

        if (array_key_exists('http_proxy', $value)) {
            $this->_usedProperties['httpProxy'] = true;
            $this->httpProxy = $value['http_proxy'];
            unset($value['http_proxy']);
        }

        if (array_key_exists('http_proxy_authentication', $value)) {
            $this->_usedProperties['httpProxyAuthentication'] = true;
            $this->httpProxyAuthentication = $value['http_proxy_authentication'];
            unset($value['http_proxy_authentication']);
        }

        if (array_key_exists('http_connect_timeout', $value)) {
            $this->_usedProperties['httpConnectTimeout'] = true;
            $this->httpConnectTimeout = $value['http_connect_timeout'];
            unset($value['http_connect_timeout']);
        }

        if (array_key_exists('http_timeout', $value)) {
            $this->_usedProperties['httpTimeout'] = true;
            $this->httpTimeout = $value['http_timeout'];
            unset($value['http_timeout']);
        }

        if (array_key_exists('http_ssl_verify_peer', $value)) {
            $this->_usedProperties['httpSslVerifyPeer'] = true;
            $this->httpSslVerifyPeer = $value['http_ssl_verify_peer'];
            unset($value['http_ssl_verify_peer']);
        }

        if (array_key_exists('http_compression', $value)) {
            $this->_usedProperties['httpCompression'] = true;
            $this->httpCompression = $value['http_compression'];
            unset($value['http_compression']);
        }

        if (array_key_exists('capture_silenced_errors', $value)) {
            $this->_usedProperties['captureSilencedErrors'] = true;
            $this->captureSilencedErrors = $value['capture_silenced_errors'];
            unset($value['capture_silenced_errors']);
        }

        if (array_key_exists('max_request_body_size', $value)) {
            $this->_usedProperties['maxRequestBodySize'] = true;
            $this->maxRequestBodySize = $value['max_request_body_size'];
            unset($value['max_request_body_size']);
        }

        if (array_key_exists('class_serializers', $value)) {
            $this->_usedProperties['classSerializers'] = true;
            $this->classSerializers = $value['class_serializers'];
            unset($value['class_serializers']);
        }

        if ([] !== $value) {
            throw new InvalidConfigurationException(sprintf('The following keys are not supported by "%s": ', __CLASS__).implode(', ', array_keys($value)));
        }
    }

    public function toArray(): array
    {
        $output = [];
        if (isset($this->_usedProperties['integrations'])) {
            $output['integrations'] = $this->integrations;
        }
        if (isset($this->_usedProperties['defaultIntegrations'])) {
            $output['default_integrations'] = $this->defaultIntegrations;
        }
        if (isset($this->_usedProperties['prefixes'])) {
            $output['prefixes'] = $this->prefixes;
        }
        if (isset($this->_usedProperties['sampleRate'])) {
            $output['sample_rate'] = $this->sampleRate;
        }
        if (isset($this->_usedProperties['enableTracing'])) {
            $output['enable_tracing'] = $this->enableTracing;
        }
        if (isset($this->_usedProperties['tracesSampleRate'])) {
            $output['traces_sample_rate'] = $this->tracesSampleRate;
        }
        if (isset($this->_usedProperties['tracesSampler'])) {
            $output['traces_sampler'] = $this->tracesSampler;
        }
        if (isset($this->_usedProperties['profilesSampleRate'])) {
            $output['profiles_sample_rate'] = $this->profilesSampleRate;
        }
        if (isset($this->_usedProperties['attachStacktrace'])) {
            $output['attach_stacktrace'] = $this->attachStacktrace;
        }
        if (isset($this->_usedProperties['attachMetricCodeLocations'])) {
            $output['attach_metric_code_locations'] = $this->attachMetricCodeLocations;
        }
        if (isset($this->_usedProperties['contextLines'])) {
            $output['context_lines'] = $this->contextLines;
        }
        if (isset($this->_usedProperties['environment'])) {
            $output['environment'] = $this->environment;
        }
        if (isset($this->_usedProperties['logger'])) {
            $output['logger'] = $this->logger;
        }
        if (isset($this->_usedProperties['spotlight'])) {
            $output['spotlight'] = $this->spotlight;
        }
        if (isset($this->_usedProperties['spotlightUrl'])) {
            $output['spotlight_url'] = $this->spotlightUrl;
        }
        if (isset($this->_usedProperties['release'])) {
            $output['release'] = $this->release;
        }
        if (isset($this->_usedProperties['serverName'])) {
            $output['server_name'] = $this->serverName;
        }
        if (isset($this->_usedProperties['ignoreExceptions'])) {
            $output['ignore_exceptions'] = $this->ignoreExceptions;
        }
        if (isset($this->_usedProperties['ignoreTransactions'])) {
            $output['ignore_transactions'] = $this->ignoreTransactions;
        }
        if (isset($this->_usedProperties['beforeSend'])) {
            $output['before_send'] = $this->beforeSend;
        }
        if (isset($this->_usedProperties['beforeSendTransaction'])) {
            $output['before_send_transaction'] = $this->beforeSendTransaction;
        }
        if (isset($this->_usedProperties['beforeSendCheckIn'])) {
            $output['before_send_check_in'] = $this->beforeSendCheckIn;
        }
        if (isset($this->_usedProperties['beforeSendMetrics'])) {
            $output['before_send_metrics'] = $this->beforeSendMetrics;
        }
        if (isset($this->_usedProperties['tracePropagationTargets'])) {
            $output['trace_propagation_targets'] = $this->tracePropagationTargets;
        }
        if (isset($this->_usedProperties['tags'])) {
            $output['tags'] = $this->tags;
        }
        if (isset($this->_usedProperties['errorTypes'])) {
            $output['error_types'] = $this->errorTypes;
        }
        if (isset($this->_usedProperties['maxBreadcrumbs'])) {
            $output['max_breadcrumbs'] = $this->maxBreadcrumbs;
        }
        if (isset($this->_usedProperties['beforeBreadcrumb'])) {
            $output['before_breadcrumb'] = $this->beforeBreadcrumb;
        }
        if (isset($this->_usedProperties['inAppExclude'])) {
            $output['in_app_exclude'] = $this->inAppExclude;
        }
        if (isset($this->_usedProperties['inAppInclude'])) {
            $output['in_app_include'] = $this->inAppInclude;
        }
        if (isset($this->_usedProperties['sendDefaultPii'])) {
            $output['send_default_pii'] = $this->sendDefaultPii;
        }
        if (isset($this->_usedProperties['maxValueLength'])) {
            $output['max_value_length'] = $this->maxValueLength;
        }
        if (isset($this->_usedProperties['transport'])) {
            $output['transport'] = $this->transport;
        }
        if (isset($this->_usedProperties['httpClient'])) {
            $output['http_client'] = $this->httpClient;
        }
        if (isset($this->_usedProperties['httpProxy'])) {
            $output['http_proxy'] = $this->httpProxy;
        }
        if (isset($this->_usedProperties['httpProxyAuthentication'])) {
            $output['http_proxy_authentication'] = $this->httpProxyAuthentication;
        }
        if (isset($this->_usedProperties['httpConnectTimeout'])) {
            $output['http_connect_timeout'] = $this->httpConnectTimeout;
        }
        if (isset($this->_usedProperties['httpTimeout'])) {
            $output['http_timeout'] = $this->httpTimeout;
        }
        if (isset($this->_usedProperties['httpSslVerifyPeer'])) {
            $output['http_ssl_verify_peer'] = $this->httpSslVerifyPeer;
        }
        if (isset($this->_usedProperties['httpCompression'])) {
            $output['http_compression'] = $this->httpCompression;
        }
        if (isset($this->_usedProperties['captureSilencedErrors'])) {
            $output['capture_silenced_errors'] = $this->captureSilencedErrors;
        }
        if (isset($this->_usedProperties['maxRequestBodySize'])) {
            $output['max_request_body_size'] = $this->maxRequestBodySize;
        }
        if (isset($this->_usedProperties['classSerializers'])) {
            $output['class_serializers'] = $this->classSerializers;
        }

        return $output;
    }

}
