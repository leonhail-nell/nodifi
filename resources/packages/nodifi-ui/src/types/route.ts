import { nodifiPortalPaths as paths } from '@nodifi/paths/apps/nodifi-portal.paths';
/**
 * Route metadata for controlling layout behavior
 */
export interface RouteHandle {
  /**
   * Controls ApplicationBar visibility
   * @default true - ApplicationBar shown by default
   */
  showApplicationBar?: boolean;

  /**
   * Controls ActionBar visibility
   * @default true - ActionBar shown by default
   */
  showActionBar?: boolean;

  /**
   * Controls BlockNavigation sidebar visibility
   * @default true - BlockNavigation shown by default
   */
  showNavigation?: boolean;

  /**
   * Controls DetailsLayout tabs visibility
   * @default true - Tabs shown by default
   */
  showTabs?: boolean;

  /**
   * Additional context for the route, useful for breadcrumbs or other UI elements
   */
  context?:
    | typeof paths.applications.path
    | typeof paths.deals.path
    | typeof paths.individuals.path
    | typeof paths.organisations.path
    | typeof paths.groups.path;
}
