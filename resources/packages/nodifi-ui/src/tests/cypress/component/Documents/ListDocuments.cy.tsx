import { application } from '@cy/fixtures';

describe('ListDocuments', () => {
  it('renders and shows default files message', () => {
    cy.navigateTo(`/v2/applications/${application.get.guid}/documents`);

    cy.contains(
      'Your application file folders are still being set up. Please refresh the page in a few minutes.'
    ).should('exist');
    cy.contains('If this message persists, please contact support.').should('exist');
  });
});
