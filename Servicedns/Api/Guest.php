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

class Guest extends \FOSSBilling\Api\AbstractApi
{
    /** DNS-01 hook. The bearer token is independent of the client's billing session. */
    public function acme(array $data): bool
    {
        $request = $this->di['request'];
        if (!$request->isMethod('POST')) {
            throw new \FOSSBilling\InformationException('Use POST for DNS challenges.', null, 405);
        }
        if (!preg_match('/^Bearer ([a-f0-9]{64})$/D', $request->headers->get('Authorization', ''), $matches)) {
            throw new \FOSSBilling\InformationException('Invalid or inactive ACME token.', null, 403);
        }

        return $this->getService()->acmeChallenge(hash('sha256', $matches[1]), $data);
    }

    /** Return only public nameservers for an enabled DNS product. */
    public function nameservers($data): array
    {
        if (empty($data['product_id'])) throw new \FOSSBilling\InformationException('Product ID is required.');
        $product = $this->di['mod_service']('product')->findOneActiveById((int)$data['product_id']);
        $type = $product && method_exists($product, 'getType') ? $product->getType() : ($product->type ?? null);
        if (!$product || $type !== 'dns') throw new \FOSSBilling\InformationException('DNS product not found.');
        return $this->getService()->getNameservers($product);
    }
}