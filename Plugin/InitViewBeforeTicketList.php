<?php
/**
 * Copyright © Mage2Expert. All rights reserved.
 */
declare(strict_types=1);

namespace Mage2Expert\HyvaCompatHelpdesk\Plugin;

use Hyva\Theme\Service\CurrentTheme;
use Magento\Framework\App\ViewInterface;
use Mage2Expert\Helpdesk\Controller\Tickets\Index;

/**
 * Hyvä only: create the shared App\View before "My Support Tickets" builds its page.
 *
 * Hyvä's layout contains blocks (e.g. the swatch list renderer) whose dependencies create App\View for the
 * first time while the page is being generated. That swaps in a new, unbuilt layout builder, so the ticket list
 * pager (created in _prepareLayout) re-runs the layout build and fails with "An element with a
 * mage2expert.helpdesk.ticket.list.pager ID already exists". Creating App\View up front avoids the swap.
 */
class InitViewBeforeTicketList
{
    /**
     * @param CurrentTheme $currentTheme
     * @param ViewInterface $view Proxy, so App\View is only created on Hyvä store views
     */
    public function __construct(
        private readonly CurrentTheme $currentTheme,
        private readonly ViewInterface $view
    ) {
    }

    /**
     * Instantiate App\View before the controller creates and builds its result page.
     *
     * @param Index $subject
     * @return void
     * @SuppressWarnings(PHPMD.UnusedFormalParameter)
     */
    public function beforeExecute(Index $subject): void
    {
        if ($this->currentTheme->isHyva()) {
            $this->view->isLayoutLoaded();
        }
    }
}
