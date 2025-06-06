import { application, currentUser, loanDetails, secondaryLender } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

describe('Send BID Document', () => {
  beforeEach(() => {
    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}`, () => {
        return HttpResponse.json({
          ...application.get,
          complianceDocumentType: 'BID',
        });
      }),
      http.get('http://localhost/users/current-user', () => {
        return HttpResponse.json({
          ...currentUser.initial,
          user: {
            ...currentUser.initial.user,
            userSettings: {
              ...currentUser.initial.user.userSettings,
              bid: true,
            },
          },
        });
      }),
    ]);
  });

  it('can render bid document', () => {
    cy.navigateTo(`/v2/applications/${application.get.guid}/loan-details`);
    cy.contains('Individual Application').should('exist');
    cy.clickButton('Actions');
    cy.contains('Send BID Document').click();

    cy.contains('Application Summary').should('exist');
    cy.contains('BID Document').should('exist');

    cy.contains('Client Preferences and Priorities').should('exist');
    cy.contains('Lender').should('exist');
    cy.contains('Loan Amount').should('exist');
    cy.contains('Payment').should('exist');
    cy.contains('Term').should('exist');
    cy.contains('Payment Frequency').should('exist');
    cy.contains('Balloon').should('exist');
    cy.contains('Priorities').should('exist');

    cy.contains('Lender Recommendation').should('exist');
    cy.contains('Lender').should('exist');
    cy.contains('Required Loan Amount').should('exist');
    cy.contains('Payment /mth (Inc AKF)').should('exist');
    cy.contains('Term').should('exist');
    cy.contains('Balloon').should('exist');
    cy.contains('Cost').should('exist');
    cy.contains('Customer Stated Priorities').should('exist');
    cy.contains('Customer Stated Needs And Objectives').should('exist');
    cy.contains('Customer Personal Circumstances').should('exist');
    cy.contains('Other Rational or Comments').should('exist');
    cy.contains('Does the client fit the Target Market Determination for the product?').should('exist');
    cy.contains(
      'Does any party to this application expect any changes to their financial circumstances in the foreseeable future that may affect their ability to repay this loan?'
    ).should('exist');

    cy.contains('Alternative Lender').should('exist');
    cy.contains('Why this is the alternative option.').should('exist');
    cy.contains('Referral Fees').should('exist');
    cy.contains('Will you be paying a referral partner for this deal?').should('exist');
    cy.getByName('payingReferralFees').within(() => {
      cy.contains('Yes').should('have.attr', 'aria-pressed', 'true');
    });
    cy.contains('Referral Partner Name').should('exist');
    cy.contains('Referral Fee Method').should('exist');
    cy.contains('Estimated Amount').should('exist');
  });

  it('show alert modal for unsaved changes', () => {
    cy.navigateTo(`/v2/applications/${application.get.guid}/loan-details`);
    cy.contains('Individual Application').should('exist');
    cy.clickButton('Actions');
    cy.contains('Send BID Document').click();

    cy.contains('Client Preferences and Priorities').should('exist');
    cy.getByName('meetsTargetMarketDetermination').within(() => {
      cy.contains('Yes').click();
    });

    cy.clickButton('Application Summary');
    cy.contains('Discard Changes').should('exist');
    cy.contains('You have unsaved changes. If you leave this page your changes will not be saved.').should('exist');
    cy.clickButton('Stay On Page');

    cy.clickByData('editClientPreferencesAndPriorities');
    cy.contains('Un-saved Changes').should('exist');
    cy.contains('If you leave this page your changes will be lost.').should('exist');
  });

  it('hide balloon if not secured product type', () => {
    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}`, () => {
        return HttpResponse.json({
          ...application.get,
          complianceDocumentType: 'BID',
        });
      }),
      http.get('http://localhost/users/current-user', () => {
        return HttpResponse.json({
          ...currentUser.initial,
          user: {
            ...currentUser.initial.user,
            userSettings: {
              ...currentUser.initial.user.userSettings,
              bid: true,
            },
          },
        });
      }),
      http.get(`http://localhost/applications/${application.get.guid}/enablement/loan-details`, () => {
        return HttpResponse.json({
          ...loanDetails.get,
          productType: 'personal-loan',
        });
      }),
    ]);

    cy.navigateTo(`/v2/applications/${application.get.guid}/loan-details`);
    cy.contains('Individual Application').should('exist');
    cy.clickButton('Actions');
    cy.contains('Send BID Document').click();

    cy.contains('Application Summary').should('exist');
    cy.contains('BID Document').should('exist');

    cy.contains('Balloon').should('not.exist');
  });

  it('can update primary lender details', () => {
    cy.navigateTo(`/v2/applications/${application.get.guid}/loan-details`);
    cy.contains('Individual Application').should('exist');
    cy.clickButton('Actions');
    cy.contains('Send BID Document').click();

    cy.clickByData('editLoanSummaryPanel');
    cy.contains('Edit Loan Specific Details');
    cy.contains('Fees and Requirements');

    cy.autocomplete('lender', ['Alex Bank']);
    cy.getByName('loanReference').clear().type('new reference');

    cy.worker([
      http.patch(`http://localhost/applications/${application.get.guid}/enablement/loan-details`, () => {
        return HttpResponse.json({
          ...loanDetails.get,
          lenderDetailsData: {
            ...loanDetails.get.lenderDetailsData,
            lender: {
              id: 27,
              name: 'Alex Bank',
              slug: 'alex-bank',
              businessName: 'Alex Bank Pty Ltd',
              address: {
                streetNumber: 'GPO Box 3',
                streetName: '',
                streetType: '',
                suburb: 'Melbourne',
                state: 'Victoria',
                postcode: '3001',
                country: 'Australia',
                full: 'GPO Box 3, Melbourne, Victoria, Australia, 3001',
              },
            },
            loanReference: 'new reference',
          },
        });
      }),
      http.get(`http://localhost/applications/${application.get.guid}/enablement/loan-details`, () => {
        return HttpResponse.json({
          ...loanDetails.get,
          lenderDetailsData: {
            ...loanDetails.get.lenderDetailsData,
            lender: {
              id: 27,
              name: 'Alex Bank',
              slug: 'alex-bank',
              businessName: 'Alex Bank Pty Ltd',
              address: {
                streetNumber: 'GPO Box 3',
                streetName: '',
                streetType: '',
                suburb: 'Melbourne',
                state: 'Victoria',
                postcode: '3001',
                country: 'Australia',
                full: 'GPO Box 3, Melbourne, Victoria, Australia, 3001',
              },
            },
            loanReference: 'new reference',
          },
        });
      }),
    ]);

    cy.clickByData('primaryAction');

    cy.contains('Loan details updated');
    cy.clickByData('editLoanSummaryPanel');
    cy.getByName('lender').should('have.value', 'Alex Bank');
    cy.getByName('loanReference').should('have.value', 'new reference');
  });

  it('can update secondary lender details', () => {
    cy.navigateTo(`/v2/applications/${application.get.guid}/loan-details`);
    cy.contains('Individual Application').should('exist');
    cy.clickButton('Actions');
    cy.contains('Send BID Document').click();

    cy.getByData('secondary-lender-edit').click();
    cy.contains('Edit Secondary Lender');
    cy.getByName('requiredLoanAmount').clear().type('1000000');
    cy.getByName('monthlyAccountFees').clear().type('1000');
    cy.getByName('loanTerm').clear().type('60');
    cy.getByName('balloon').clear().type('200');

    cy.worker([
      http.patch(`http://localhost/applications/${application.get.guid}/enablement/bid/secondary-lender`, () => {
        return HttpResponse.json(secondaryLender.get);
      }),
      http.get(`http://localhost/applications/${application.get.guid}/enablement/bid/secondary-lender`, () => {
        return HttpResponse.json({
          ...secondaryLender.get,
          requiredLoanAmount: {
            value: '1000000.00',
            currency: '$1,000,000.00',
          },
          loanTerm: 60,
          balloon: {
            value: '200.00',
            currency: '$200.00',
          },
          monthlyAccountKeepingFee: {
            value: '1000.00',
            currency: '$1,000.00',
          },
        });
      }),
    ]);

    cy.clickByData('primaryAction');

    cy.contains('Secondary lender details updated');
    cy.getByData('secondary-lender-edit').click();
    cy.getByName('requiredLoanAmount').should('have.value', '1,000,000.00');
    cy.getByName('monthlyAccountFees').should('have.value', '1,000.00');
    cy.getByName('loanTerm').should('have.value', '60');
    cy.getByName('balloon').should('have.value', '200.00');
  });

  it('save bid document', () => {
    cy.navigateTo(`/v2/applications/${application.get.guid}/loan-details`);
    cy.contains('Individual Application').should('exist');
    cy.clickButton('Actions');
    cy.contains('Send BID Document').click();

    cy.getByName('cost').clear();
    cy.getByName('customerStatedPriorities').clear().type('test');
    cy.getByName('customerStatedNeedsAndObjectives').clear().type('test');
    cy.getByName('customerPersonalCircumstances').clear().type('test');
    cy.getByName('otherRationaleOrComments').clear().type('test');
    cy.getByName('meetsTargetMarketDetermination').within(() => {
      cy.contains('No').click();
    });
    cy.getByName('whyCustomerDoesNotMeetTargetMarket').clear().type('test');
    cy.getByName('changingCircumstancesDetails').clear().type('test');
    cy.getByName('payingReferralFees').within(() => {
      cy.contains('Yes').click();
    });
    cy.getByName('referralPartnerName').clear().type('test');
    cy.getByName('referralFeeMethod').within(() => {
      cy.contains('$').click();
    });
    cy.getByName('referralFeeEstimate').clear().type('200');

    cy.clickButton('Save Changes');
    cy.contains('BID Document updated successfully').should('exist');
  });

  it('save bid document with incomplete data', () => {
    cy.navigateTo(`/v2/applications/${application.get.guid}/loan-details`);
    cy.contains('Individual Application').should('exist');
    cy.clickButton('Actions');
    cy.contains('Send BID Document').click();

    cy.getByName('cost').clear();
    cy.getByName('customerStatedPriorities').clear();
    cy.getByName('customerStatedNeedsAndObjectives').clear();
    cy.getByName('customerPersonalCircumstances').clear();
    cy.getByName('otherRationaleOrComments').clear();

    cy.clickButton('Save Changes');
    cy.contains('BID Document updated successfully').should('exist');
  });

  it('send bid document', () => {
    cy.navigateTo(`/v2/applications/${application.get.guid}/loan-details`);
    cy.contains('Individual Application').should('exist');
    cy.clickButton('Actions');
    cy.contains('Send BID Document').click();

    cy.clickButton('BID Document');
  });
});
