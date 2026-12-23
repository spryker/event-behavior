<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\EventBehavior\Business\DeferredEvent;

use Generated\Shared\Transfer\DeferredEventTransfer;
use Spryker\Zed\EventBehavior\Dependency\Service\EventBehaviorToUtilEncodingInterface;
use Spryker\Zed\EventBehavior\Persistence\EventBehaviorEntityManagerInterface;
use Spryker\Zed\EventBehavior\Persistence\Propel\Behavior\EventBehavior;
use Spryker\Zed\Kernel\RequestIdentifier;

class DeferredEventCreator implements DeferredEventCreatorInterface
{
    protected const int ENTITY_IDS_CHUNK_SIZE = 500;

    /**
     * @param \Spryker\Zed\EventBehavior\Persistence\EventBehaviorEntityManagerInterface $eventBehaviorEntityManager
     * @param \Spryker\Zed\EventBehavior\Dependency\Service\EventBehaviorToUtilEncodingInterface $utilEncodingService
     */
    public function __construct(
        protected EventBehaviorEntityManagerInterface $eventBehaviorEntityManager,
        protected EventBehaviorToUtilEncodingInterface $utilEncodingService,
    ) {
    }

    /**
     * @param \Generated\Shared\Transfer\DeferredEventTransfer $deferredEventTransfer
     *
     * @return void
     */
    public function createDeferredEvent(DeferredEventTransfer $deferredEventTransfer): void
    {
        $eventName = $deferredEventTransfer->getEventNameOrFail();

        foreach (array_chunk($deferredEventTransfer->getEntityIds(), max(1, static::ENTITY_IDS_CHUNK_SIZE)) as $entityIds) {
            $this->eventBehaviorEntityManager->createEventBehaviorEntityChange(
                (string)$this->utilEncodingService->encodeJson([
                    EventBehavior::EVENT_CHANGE_NAME => $eventName,
                    EventBehavior::EVENT_CHANGE_ENTITY_IDS => $entityIds,
                ]),
                RequestIdentifier::getRequestId(),
            );
        }
    }
}
