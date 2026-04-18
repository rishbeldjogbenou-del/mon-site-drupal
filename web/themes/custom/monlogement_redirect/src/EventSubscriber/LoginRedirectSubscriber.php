<?php
namespace Drupal\monlogement_redirect\EventSubscriber;

use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpKernel\Event\ResponseEvent;
use Symfony\Component\HttpKernel\KernelEvents;
use Symfony\Component\HttpFoundation\RedirectResponse;

class LoginRedirectSubscriber implements EventSubscriberInterface {

  public function onResponse(ResponseEvent $event) {
    $request = $event->getRequest();
    $current_user = \Drupal::currentUser();
    
    if ($request->getPathInfo() == '/user/login' || 
        strpos($request->getPathInfo(), '/user/') !== false) {
      $roles = $current_user->getRoles();
      if (in_array('proprietaire', $roles)) {
        $event->setResponse(new RedirectResponse('/mon-site-drupal/web/dashboard-proprietaire'));
      } elseif (in_array('etudiant', $roles)) {
        $event->setResponse(new RedirectResponse('/mon-site-drupal/web/dashboard-etudiant'));
      }
    }
  }

  public static function getSubscribedEvents() {
    return [KernelEvents::RESPONSE => ['onResponse']];
  }
}