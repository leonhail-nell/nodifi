import { applicationRoutes } from '@/routes';
import { application } from '@cy/fixtures';

describe('ListDocuments', () => {
  beforeEach(() => {
    cy.mountRouterComponent({
      routeObject: applicationRoutes,
      initialRoute: `/v2/applications/${application.get.guid}/documents`,
    });
  });

  it('renders and shows default files message', () => {
    cy.contains(
      'Your application file folders are still being set up. Please refresh the page in a few minutes.'
    ).should('exist');
    cy.contains('If this message persists, please contact support.').should('exist');
  });
});
