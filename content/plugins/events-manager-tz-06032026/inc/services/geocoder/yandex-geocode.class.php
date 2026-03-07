<?php

/**
 * Яндекс API геокодер. [https://geocode-maps.yandex.ru/1.x/]
 * Определение координат по введенному адресу.
 */

defined('ABSPATH') || exit;

class EmYandexGeoCode extends EmGeoCode
{
    private const API_URL = 'https://geocode-maps.yandex.ru/1.x/';

    public function __construct($api_key)
    {
        $this->api_key = $api_key;
        $this->lang = 'ru_RU';
    }

    /**
     * @return array ["lat" => float, "lng" => float] | []
     */
    public function getCoords(): array
    {

        if (!$this->checkParams()) return [];


        $this->buildUrl();
        $this->query();

        return $this->parseCoords();
    }


    /**
     * @return void
     */
    private function buildUrl(): void
    {
        $this->queryUrl = add_query_arg([
            'apikey' => $this->api_key,
            'geocode' => $this->address,
            'format' => 'json',
            'results' => 1,
            'lang' => $this->lang,
        ], self::API_URL);
    }


    /**
     * @return array
     */
    private function parseCoords(): array
    {
        if (!$this->isSuccess()) {
            return [];
        }


        $pos = $this->response
            ->response
            ->GeoObjectCollection
            ->featureMember[0]
            ->GeoObject
            ->Point
            ->pos
            ?? null;

        if (!$pos) {
            $this->error['parse'] = 'Cannot parse Point.pos from response';
            return [];
        }

        [$lng, $lat] = explode(' ', trim($pos));
        return [
            'lat' => round((float)$lat, 7),
            'lng' => round((float)$lng, 7),
        ];
    }

    /**
     * @return void
     */
    protected function handleResponse(): void
    {
        $found = $this->response
            ->response
            ->GeoObjectCollection
            ->metaDataProperty
            ->GeocoderResponseMetaData
            ->found
            ?? 0;

        if ((int)$found === 0) {
            $this->error['not_found'] = sprintf(
                'Geocoder found 0 results for address: "%s"',
                $this->address
            );
        }
    }
}
