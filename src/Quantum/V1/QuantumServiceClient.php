<?php
// GENERATED CODE -- DO NOT EDIT!

namespace Quantum\V1;

/**
 */
class QuantumServiceClient extends \Grpc\BaseStub {

    /**
     * @param string $hostname hostname
     * @param array $opts channel options
     * @param \Grpc\Channel $channel (optional) re-use channel object
     */
    public function __construct($hostname, $opts, $channel = null) {
        parent::__construct($hostname, $opts, $channel);
    }

    /**
     * @param \Quantum\V1\SubmitJobRequest $argument input argument
     * @param array $metadata metadata
     * @param array $options call options
     * @return \Grpc\UnaryCall
     */
    public function SubmitJob(\Quantum\V1\SubmitJobRequest $argument,
      $metadata = [], $options = []) {
        return $this->_simpleRequest('/quantum.v1.QuantumService/SubmitJob',
        $argument,
        ['\Quantum\V1\SubmitJobResponse', 'decode'],
        $metadata, $options);
    }

    /**
     * @param \Quantum\V1\GetJobRequest $argument input argument
     * @param array $metadata metadata
     * @param array $options call options
     * @return \Grpc\UnaryCall
     */
    public function GetJob(\Quantum\V1\GetJobRequest $argument,
      $metadata = [], $options = []) {
        return $this->_simpleRequest('/quantum.v1.QuantumService/GetJob',
        $argument,
        ['\Quantum\V1\GetJobResponse', 'decode'],
        $metadata, $options);
    }

    /**
     * @param \Quantum\V1\ListJobsRequest $argument input argument
     * @param array $metadata metadata
     * @param array $options call options
     * @return \Grpc\UnaryCall
     */
    public function ListJobs(\Quantum\V1\ListJobsRequest $argument,
      $metadata = [], $options = []) {
        return $this->_simpleRequest('/quantum.v1.QuantumService/ListJobs',
        $argument,
        ['\Quantum\V1\ListJobsResponse', 'decode'],
        $metadata, $options);
    }

    /**
     * @param \Quantum\V1\GetBudgetSummaryRequest $argument input argument
     * @param array $metadata metadata
     * @param array $options call options
     * @return \Grpc\UnaryCall
     */
    public function GetBudgetSummary(\Quantum\V1\GetBudgetSummaryRequest $argument,
      $metadata = [], $options = []) {
        return $this->_simpleRequest('/quantum.v1.QuantumService/GetBudgetSummary',
        $argument,
        ['\Quantum\V1\GetBudgetSummaryResponse', 'decode'],
        $metadata, $options);
    }

    /**
     * @param \Quantum\V1\ListBackendHealthRequest $argument input argument
     * @param array $metadata metadata
     * @param array $options call options
     * @return \Grpc\UnaryCall
     */
    public function ListBackendHealth(\Quantum\V1\ListBackendHealthRequest $argument,
      $metadata = [], $options = []) {
        return $this->_simpleRequest('/quantum.v1.QuantumService/ListBackendHealth',
        $argument,
        ['\Quantum\V1\ListBackendHealthResponse', 'decode'],
        $metadata, $options);
    }

    /**
     * @param \Quantum\V1\ReconcileUnknownJobsRequest $argument input argument
     * @param array $metadata metadata
     * @param array $options call options
     * @return \Grpc\UnaryCall
     */
    public function ReconcileUnknownJobs(\Quantum\V1\ReconcileUnknownJobsRequest $argument,
      $metadata = [], $options = []) {
        return $this->_simpleRequest('/quantum.v1.QuantumService/ReconcileUnknownJobs',
        $argument,
        ['\Quantum\V1\ReconcileUnknownJobsResponse', 'decode'],
        $metadata, $options);
    }

}
