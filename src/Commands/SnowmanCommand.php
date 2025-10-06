<?php

namespace TerminusPluginProject\Snowman\Commands;

use Pantheon\Terminus\Commands\Site\SiteCommand;
use Pantheon\Terminus\Site\SiteAwareInterface;
use Pantheon\Terminus\Site\SiteAwareTrait;

class SnowmanCommand extends SiteCommand implements SiteAwareInterface
{
  use SiteAwareTrait;

  /**
   * Unfreezes a Pantheon website.
   *
   * @authorize
   *
   * @command snowman
   * @aliases site:unfreeze
   *
   * @param string $site_name Site to unfreeze
   *
   * @usage terminus snowman <site>
   */
  public function snowman($site_name)
  {
    /** @var \Pantheon\Terminus\Models\Site $site */
    $site = $this->sites()->get($site_name);

    return $site->getWorkflows()->create('unfreeze_site');
  }

}