<?php
// GENERATED CODE -- DO NOT EDIT!

namespace Insight\V1;

/**
 */
class InsightServiceClient extends \Grpc\BaseStub {

    /**
     * @param string $hostname hostname
     * @param array $opts channel options
     * @param \Grpc\Channel $channel (optional) re-use channel object
     */
    public function __construct($hostname, $opts, $channel = null) {
        parent::__construct($hostname, $opts, $channel);
    }

    /**
     * @param \Insight\V1\ParseAddressRequest $argument input argument
     * @param array $metadata metadata
     * @param array $options call options
     * @return \Grpc\UnaryCall
     */
    public function ParseAddress(\Insight\V1\ParseAddressRequest $argument,
      $metadata = [], $options = []) {
        return $this->_simpleRequest('/insight.v1.InsightService/ParseAddress',
        $argument,
        ['\Insight\V1\ParseAddressResponse', 'decode'],
        $metadata, $options);
    }

}
