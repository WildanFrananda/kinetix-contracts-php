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

    /**
     * @param \Insight\V1\EstimateShippingWeightRequest $argument input argument
     * @param array $metadata metadata
     * @param array $options call options
     * @return \Grpc\UnaryCall
     */
    public function EstimateShippingWeight(\Insight\V1\EstimateShippingWeightRequest $argument,
      $metadata = [], $options = []) {
        return $this->_simpleRequest('/insight.v1.InsightService/EstimateShippingWeight',
        $argument,
        ['\Insight\V1\EstimateShippingWeightResponse', 'decode'],
        $metadata, $options);
    }

    /**
     * @param \Insight\V1\SuggestCategoryRequest $argument input argument
     * @param array $metadata metadata
     * @param array $options call options
     * @return \Grpc\UnaryCall
     */
    public function SuggestCategory(\Insight\V1\SuggestCategoryRequest $argument,
      $metadata = [], $options = []) {
        return $this->_simpleRequest('/insight.v1.InsightService/SuggestCategory',
        $argument,
        ['\Insight\V1\SuggestCategoryResponse', 'decode'],
        $metadata, $options);
    }

    /**
     * @param \Insight\V1\ClassifyReviewEmotionRequest $argument input argument
     * @param array $metadata metadata
     * @param array $options call options
     * @return \Grpc\UnaryCall
     */
    public function ClassifyReviewEmotion(\Insight\V1\ClassifyReviewEmotionRequest $argument,
      $metadata = [], $options = []) {
        return $this->_simpleRequest('/insight.v1.InsightService/ClassifyReviewEmotion',
        $argument,
        ['\Insight\V1\ClassifyReviewEmotionResponse', 'decode'],
        $metadata, $options);
    }

    /**
     * @param \Insight\V1\ForecastDemandRequest $argument input argument
     * @param array $metadata metadata
     * @param array $options call options
     * @return \Grpc\UnaryCall
     */
    public function ForecastDemand(\Insight\V1\ForecastDemandRequest $argument,
      $metadata = [], $options = []) {
        return $this->_simpleRequest('/insight.v1.InsightService/ForecastDemand',
        $argument,
        ['\Insight\V1\ForecastDemandResponse', 'decode'],
        $metadata, $options);
    }

}
