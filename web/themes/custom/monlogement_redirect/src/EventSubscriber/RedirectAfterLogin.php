<?php
namespace Drupal\monlogement_redirect\EventSubscriber;

use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpKernel\Event\ResponseEvent;
use Symfony\Component\HttpKernel\KernelEvents;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Drupal\Core\Session\AccountInterface;

class RedirectAfterLogin implements EventSubscriberInterface {
  protected $account;
  
  public function __construct(AccountInterface $account) {
    $this->account = $account;
  }
  
  public function redirectAfterLogin(ResponseEvent $event) {
    $request = $event->getRequest();
    $path = $request->getPathInfo();
    
    if (strpos($path, '/user/') === 0 && $this->account->isAuthenticated()) {
      $roles = $this->account->getRoles();
      if (in_array('proprietaire', $roles)) {
        $event->setResponse(new RedirectResponse('/mon-site-drupal/web/dashboard-proprietaire'));
      } elseif (in_array('etudiant', $roles)) {
        $event->setResponse(new RedirectResponse('/mon-site-drupal/web/dashboard-etudiant'));
      }
    }
  }
  
  public static function getSubscribedEvents() {
    return [KernelEvents::REQUEST => ['redirectAfterLogin', 100]];
  }
}