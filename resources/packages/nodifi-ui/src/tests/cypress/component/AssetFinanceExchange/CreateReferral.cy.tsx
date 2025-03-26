import { referralHubs } from '@cy/fixtures';
import { http, HttpResponse } from 'msw';

describe('Asset Finance Exchange - Create Referral', () => {
  beforeEach(() => {
    cy.mountRouterComponentForAfx({
      containerProps: {
        sx: {
          maxWidth: '100vw !important',
          height: '100vh',
        },
      },
    });

    cy.navigateTo(`/create-referral`);
  });

  it('shows the create referral form and shows validation errors when form incomplete form on next', () => {
    cy.contains('h2', 'New Tick n Flick Referral').should('exist');
    cy.contains('h4', 'Lending Requirements').should('exist');

    cy.getByName('createReferralForm.loanPurpose').get('input').should('be.disabled');
    cy.clickButton('Next');

    cy.contains('Loan Amount is required').should('exist');
    cy.contains('Business Use is required').should('exist');
    cy.contains('Submission Notes is required').should('exist');
    cy.contains('First Name is required').should('exist');
    cy.contains('Last Name is required').should('exist');
    cy.contains('Mobile Number is required').should('exist');
    cy.contains('Invalid email').should('exist');
    cy.contains('Required').should('exist');
  });

  it('will reset the loan purpose to unsecured if set to something not shared between commercial and consumer options', () => {
    cy.contains('h2', 'New Tick n Flick Referral').should('exist');
    cy.contains('h4', 'Lending Requirements').should('exist');

    cy.getByName('createReferralForm.loanAmount').type('10000').should('have.value', '10,000');
    cy.getByName('createReferralForm.isForBusiness').clickButton('Yes');
    cy.autocomplete('createReferralForm.loanPurpose', ['Prime Mover']);

    cy.getByName('createReferralForm.isForBusiness').clickButton('No');
    cy.getByName('createReferralForm.loanPurpose').within(() => cy.get('input').should('have.value', 'Unsecured'));
    cy.autocomplete('createReferralForm.loanPurpose', ['Motor Vehicle']);
    cy.getByName('createReferralForm.isForBusiness').clickButton('Yes');
    cy.getByName('createReferralForm.loanPurpose').within(() => cy.get('input').should('have.value', 'Motor Vehicle'));
  });

  it('will show the employee name and novated lease option when loan purpose and is for business set correctly', () => {
    cy.contains('h2', 'New Tick n Flick Referral').should('exist');
    cy.contains('h4', 'Lending Requirements').should('exist');

    cy.getByName('createReferralForm.loanAmount').type('10000').should('have.value', '10,000');
    cy.getByName('createReferralForm.isForBusiness').clickButton('Yes');
    cy.autocomplete('createReferralForm.loanPurpose', ['Motor Vehicle']);

    cy.getByName('createReferralForm.isNovatedLease').should('not.exist');
    cy.getByName('createReferralForm.employerName').should('not.exist');

    cy.getByName('createReferralForm.isForBusiness').clickButton('No');
    cy.getByName('createReferralForm.isNovatedLease').within(() => cy.clickButton('Yes'));
    cy.getByName('createReferralForm.employerName').type('Employer Name').should('have.value', 'Employer Name');
  });

  it('will redirect the user to see no referral partners page if no agreements in place', () => {
    cy.worker([
      http.get(`http://localhost/referral-hubs`, () => {
        return HttpResponse.json(referralHubs.get.nohubs);
      }),
    ]);

    cy.contains('h2', 'No referral partners found.').should('exist');
    cy.contains(
      'There are no partners with an active referral agreement, please view the marketplace and create an agreement before creating a referral.'
    ).should('exist');

    cy.clickButton('Marketplace');
    cy.url().should('include', '/marketplace');
  });
});
