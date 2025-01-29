import { EnumsReferralHubsReferralHubAgreementStatus } from '@/types/enums';
import { currentUser } from '@cy/fixtures';
import { http, HttpResponse } from 'msw';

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

        cy.intercept('http://localhost/referral-hubs/owned/agreements',)

        cy.contains('h4', 'This page doesn\'t exist').should('exist');
    });
});
