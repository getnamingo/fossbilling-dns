<?php

/*
 * FOSSBilling-DNS module
 *
 * Copyright (c) 2023-2027 Association NAMINGO
 * Copyright (c) 2025-2027 Namingo contributors
 *
 * Originally developed by Taras Kondratyuk,
 * with contributions from Terbora Ltd.
 *
 * Licensed under the Apache License, Version 2.0.
 * May contain portions of FOSSBilling sample modules, also licensed under Apache-2.0.
 * See the LICENSE file for the full license text.
 *
 * SPDX-License-Identifier: Apache-2.0
 */

namespace Box\Mod\Servicedns\Api;

class Client extends \FOSSBilling\Api\AbstractApi
{
    /**
     * Used to add a DNS record for a specified domain.
     *
     * @param array $data An array containing the necessary information for adding a DNS record.
     */
    public function add($data): bool
    {
        return $this->getService()->addRecord($data, $this->getIdentity());
    }
    
    /**
     * Used to update a DNS record for a specified domain.
     *
     * @param array $data An array containing the necessary information for updating a DNS record.
     */
    public function update($data): bool
    {
        return $this->getService()->updateRecord($data, $this->getIdentity());
    }

    /**
     * Used to delete a DNS record for a specified domain.
     *
     * @param array $data An array containing the identification information of the DNS record to be deleted.
     */
    public function del($data): bool
    {
        return $this->getService()->delRecord($data, $this->getIdentity());
    }

    public function acme_token(array $data): \Symfony\Component\HttpFoundation\JsonResponse
    {
        if (!$this->di['request']->isMethod('POST')) {
            throw new \FOSSBilling\InformationException('Use POST to manage ACME tokens.', null, 405);
        }

        $result = $this->getService()->manageAcmeToken($data, $this->getIdentity());
        return new \Symfony\Component\HttpFoundation\JsonResponse(
            ['result' => $result, 'error' => null], 200, ['Cache-Control' => 'private, no-store']
        );
    }

    public function dnssec($data): array
    {
        return $this->getService()->getDnssec(
            $data,
            $this->getIdentity()
        );
    }

    public function dnssec_enable($data): bool
    {
        return $this->getService()->enableDnssec(
            $data,
            $this->getIdentity()
        );
    }

    public function dnssec_disable($data): bool
    {
        return $this->getService()->disableDnssec(
            $data,
            $this->getIdentity()
        );
    }
}