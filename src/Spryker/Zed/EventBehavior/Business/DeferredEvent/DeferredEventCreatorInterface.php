<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\EventBehavior\Business\DeferredEvent;

use Generated\Shared\Transfer\DeferredEventTransfer;

interface DeferredEventCreatorInterface
{
    public function createDeferredEvent(DeferredEventTransfer $deferredEventTransfer): void;
}
