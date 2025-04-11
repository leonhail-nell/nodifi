import { currentUser, referralHubAgreement } from '@cy/fixtures';
import { EnumsReferralHubsReferralHubAgreementStatus } from '@nodifi/types';
import { HttpResponse, http } from 'msw';

describe('Referral Hub Owned Agreements', () => {
  it('shows a list of owned agreements for a hub owner', () => {
    cy.navigateTo('/marketplace/owned');

    cy.worker([
      http.get('http://localhost/users/current-user', () => {
        return HttpResponse.json(currentUser.get.hubowner);
      }),
    ]);

    cy.contains('Referral Agreements').should('exist');

    cy.getByData('agreements-table').should('exist');
    cy.getByData('agreements-table').find('tbody').find('tr').should('have.length', 10);
  });

  it('can view and terminate an active agreement', () => {
    cy.navigateTo('/marketplace/owned');

    cy.worker([
      http.get('http://localhost/users/current-user', () => {
        return HttpResponse.json(currentUser.get.hubowner);
      }),
    ]);

    cy.contains('Referral Agreements').should('exist');
    cy.contains('span', 'Agreement Active').should('exist');

    cy.getByData('agreements-table').should('exist');
    cy.getByData('agreements-table')
      .find('tbody')
      .contains(EnumsReferralHubsReferralHubAgreementStatus.AgreementActive)
      .click();

    cy.contains('Manage Referral Agreement').should('exist');

    cy.scrollTo('bottom');

    cy.clickButton('Terminate Agreement');

    cy.contains('Terminate Agreement?').should('exist');
    cy.clickByData('primary-action');

    cy.getByData('agreements-table').find('tbody').find('tr').should('have.length', 10);
  });

  it('does not render the page if the agreements call fails', () => {
    cy.ignoreHttpErrors();
    cy.navigateTo('/marketplace/owned');

    cy.worker([
      http.get('http://localhost/users/current-user', () => {
        return HttpResponse.json(currentUser.get.hubowner);
      }),

      http.get('http://localhost/referral-hubs/owned/agreements', () => {
        return HttpResponse.json(null, { status: 403 });
      }),
    ]);

    cy.intercept('http://localhost/referral-hubs/owned/agreements');

    cy.contains('h4', "This page doesn't exist").should('exist');
  });

  it('can view and terminate a pending agreement', () => {
    cy.navigateTo('/marketplace/owned');

    cy.worker([
      http.get('http://localhost/users/current-user', () => {
        return HttpResponse.json(currentUser.get.hubowner);
      }),

      http.get(`http://localhost/referral-hubs/owned/agreements/:id`, () => {
        return HttpResponse.json(referralHubAgreement.get.pendingAgreement);
      }),
    ]);

    cy.contains('Referral Agreements').should('exist');
    cy.contains('span', 'Agreement Active').should('not.exist');

    cy.getByData('agreements-table').should('exist');
    cy.getByData('agreements-table')
      .find('tbody')
      .contains(EnumsReferralHubsReferralHubAgreementStatus.AgreementPending)
      .click();

    cy.contains('Manage Referral Agreement').should('exist');

    cy.scrollTo('bottom');

    cy.clickButton('Terminate Agreement');

    cy.contains('Terminate Agreement?').should('exist');
    cy.clickByData('primary-action');

    cy.getByData('agreements-table').find('tbody').find('tr').should('have.length', 10);
  });

  it('can view a terminated agreement from the list of owned agreements', () => {
    cy.navigateTo('/marketplace/owned');

    cy.worker([
      http.get('http://localhost/users/current-user', () => {
        return HttpResponse.json(currentUser.get.hubowner);
      }),

      http.get(`http://localhost/referral-hubs/owned/agreements/:id`, () => {
        return HttpResponse.json(referralHubAgreement.get.terminatedAgreement);
      }),
    ]);

    cy.contains('Referral Agreements').should('exist');
    cy.contains('span', 'Agreement Terminated').should('exist');

    cy.getByData('agreements-table').should('exist');
    cy.getByData('agreements-table')
      .find('tbody')
      .contains(EnumsReferralHubsReferralHubAgreementStatus.AgreementTerminated)
      .click();

    cy.contains('Manage Referral Agreement').should('exist');

    cy.scrollTo('bottom');

    cy.contains('Terminate Agreement').should('not.exist');
  });
});
