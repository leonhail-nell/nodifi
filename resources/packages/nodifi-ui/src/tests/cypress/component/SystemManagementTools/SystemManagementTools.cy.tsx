import { currentUser } from '@cy/fixtures';
import { http, HttpResponse } from 'msw';

describe('System Management Tools', () => {
  it('shows and navigates for non-hub user in salesforce', () => {
    cy.navigateTo('/system-management');

    cy.worker([
      http.get('http://localhost/users/current-user', () => {
        return HttpResponse.json(currentUser.get.nodificrm);
      }),
    ]);

    cy.contains('System Management').should('exist');

    cy.contains('Asset Finance Exchange').should('exist');

    cy.clickByData('marketplace');
    cy.contains('Marketplace').should('exist');
    cy.clickByData('NavigationBackButton');

    cy.getByData('hub-settings').should('not.exist');
    cy.getByData('hub-profile').should('not.exist');
    cy.getByData('agreements').should('not.exist');
    cy.getByData('group-settings').should('not.exist');

    cy.contains('Other').should('exist');
    cy.contains('Group Settings').should('not.exist');
    cy.contains('Lender Integration').filter(':visible').click();
    cy.clickByData('NavigationBackButton');

    cy.contains('Incident Reporting').should('exist');
    cy.clickByData('incident-reporting');
    cy.clickByData('NavigationBackButton');
  });

  it('shows and navigates a hub user with group and execute access in salesforce', () => {
    cy.navigateTo('/system-management');

    cy.worker([
      http.get('http://localhost/users/current-user', () => {
        return HttpResponse.json(currentUser.get.hubowner);
      }),
    ]);

    cy.contains('System Management').should('exist');

    cy.contains('Asset Finance Exchange').should('exist');

    cy.clickByData('marketplace');
    cy.contains('Marketplace').should('exist');
    cy.clickByData('NavigationBackButton');

    cy.clickByData('agreements');
    cy.contains('Referral Agreements').should('exist');
    cy.clickByData('NavigationBackButton');

    cy.clickByData('hub-settings');
    cy.contains('Marketplace Settings').should('exist');
    cy.clickByData('NavigationBackButton');

    cy.clickByData('hub-profile');
    cy.contains('Marketplace Profile').should('exist');
    cy.clickByData('NavigationBackButton');

    cy.contains('Other').should('exist');

    cy.clickByData('group-settings');
    cy.contains('Group Settings').should('exist');
    cy.clickByData('NavigationBackButton');

    cy.clickByData('integration-settings');
    cy.contains('Integration Settings').should('exist');
    cy.clickByData('NavigationBackButton');

    cy.contains('Incident Reporting').should('exist');
    cy.clickByData('incident-reporting');
    cy.clickByData('NavigationBackButton');
  });

  it('shows and navigates a mycrm user their tools page', () => {
    cy.navigateTo('/system-management');

    cy.worker([
      http.get('http://localhost/users/current-user', () => {
        return HttpResponse.json(currentUser.get.mycrm);
      }),
    ]);

    cy.contains('Asset Settings').should('exist');

    cy.getByData('group-settings').should('not.exist');

    cy.clickByData('lender-integrations');
    cy.contains('Lender Integration Settings').should('exist');
    cy.clickByData('NavigationBackButton');
  });

  it('shows and navigates a mycrm user with group view access', () => {
    cy.navigateTo('/system-management');

    cy.worker([
      http.get('http://localhost/users/current-user', () => {
        return HttpResponse.json({
          ...currentUser.get.mycrm,
          user: {
            ...currentUser.get.mycrm.user,
            userSettings: {
              ...currentUser.get.mycrm.user.userSettings,
              canViewGroups: true,
            },
          },
        });
      }),
    ]);

    cy.contains('Asset Settings').should('exist');

    cy.clickByData('group-settings');
    cy.contains('Group Settings').should('exist');
    cy.clickByData('NavigationBackButton');

    cy.clickByData('lender-integrations');
    cy.contains('Lender Integration Settings').should('exist');
    cy.clickByData('NavigationBackButton');
  });

  it('shows the same options as NodifiCRM when user crm is PSP', () => {
    cy.navigateTo('/system-management');

    cy.worker([
      http.get('http://localhost/users/current-user', () => {
        return HttpResponse.json(currentUser.get.psp);
      }),
    ]);

    cy.contains('System Management').should('exist');

    cy.contains('Asset Finance Exchange').should('exist');

    cy.clickByData('marketplace');
    cy.contains('Marketplace').should('exist');
    cy.clickByData('NavigationBackButton');

    cy.clickByData('agreements');
    cy.contains('Referral Agreements').should('exist');
    cy.clickByData('NavigationBackButton');

    cy.clickByData('hub-settings');
    cy.contains('Marketplace Settings').should('exist');
    cy.clickByData('NavigationBackButton');

    cy.clickByData('hub-profile');
    cy.contains('Marketplace Profile').should('exist');
    cy.clickByData('NavigationBackButton');

    cy.contains('Other').should('exist');
    cy.contains('Group Settings').should('not.exist');

    cy.clickByData('integration-settings');
    cy.contains('Integration Settings').should('exist');
    cy.clickByData('NavigationBackButton');

    cy.contains('Incident Reporting').should('exist');
    cy.clickByData('incident-reporting');
    cy.clickByData('NavigationBackButton');
  });

  it('defaults to the basic system management experience when user has no crm associated', () => {
    cy.navigateTo('/system-management');

    cy.worker([
      http.get('http://localhost/users/current-user', () => {
        return HttpResponse.json(currentUser.get.nocrm);
      }),
    ]);

    cy.contains('System Management').should('exist');

    cy.contains('Asset Finance Exchange').should('exist');

    cy.clickByData('marketplace');
    cy.contains('Marketplace').should('exist');
    cy.clickByData('NavigationBackButton');

    cy.contains('Referral Agreements').should('not.exist');
    cy.contains('Marketplace Settings').should('not.exist');
    cy.contains('Marketplace Profile').should('not.exist');

    cy.contains('Other').should('exist');
    cy.contains('Group Settings').should('not.exist');

    cy.clickByData('integration-settings');
    cy.contains('Integration Settings').should('exist');
    cy.clickByData('NavigationBackButton');

    cy.contains('Incident Reporting').should('exist');
    cy.clickByData('incident-reporting');
    cy.clickByData('NavigationBackButton');
  });
});
