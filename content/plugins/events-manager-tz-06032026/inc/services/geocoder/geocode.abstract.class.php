<?php

/**
 * Абстрактный класс геокодера,
 * в дальнейшем позволит легко подключить
 *  - гугл геокодер, или
 *  - api.opencagedata.com - (тоже неплохой геокодер, определяет то что гугл не осилил)
 */

defined('ABSPATH') || exit;

abstract class EmGeoCode
{

    protected string $address = '';
    protected string $lang = 'ru_RU';
    protected string $api_key = '';
    protected array $error = [];
    protected string $queryUrl = '';

    /**
     * @var object|null
     */
    protected ?object $response = null;


    /**
     * @param string $address
     * @return $this
     */
    public function setAddress(string $address): self
    {
        $this->address = $address;
        return $this;
    }

    /**
     * @param string $lang
     * @return $this
     */
    public function setLang(string $lang): self
    {
        $this->lang = $lang;
        return $this;
    }


    /**
     * @return array ['lat' => float, 'lng' => float] || [] .
     */
    abstract public function getCoords(): array;

    /**
     * @return bool
     */
    public function isSuccess(): bool
    {
        return empty($this->error);
    }

    /**
     * @return array
     */
    public function getError(): array
    {
        return $this->error;
    }


    /**
     * @return bool
     */
    protected function checkParams(): bool
    {
        if (empty($this->api_key)) {
            $this->error['api_key'] = 'API key is empty';
        }
        if (empty($this->address)) {
            $this->error['address'] = 'Address is empty';
        }
        return empty($this->error);
    }


    /**
     * @return void
     */
    protected function query(): void
    {
        $response = wp_remote_get($this->queryUrl, [
            'timeout' => 10,
            'sslverify' => true,
        ]);

        if (is_wp_error($response)) {
            $this->error['http'] = $response->get_error_message();
            return;
        }

        $body = wp_remote_retrieve_body($response);
        $this->response = json_decode($body);

        if (json_last_error() !== JSON_ERROR_NONE) {
            $this->error['json'] = 'Invalid JSON response';
            return;
        }

        $this->handleResponse();
    }

    /**
     * @return void
     */
    abstract protected function handleResponse(): void;
}
