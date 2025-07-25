import { application, cpdd, loanDetails } from '@cy/fixtures';
import { format } from 'date-fns';
import { HttpResponse, http } from 'msw';
import { transformAppNameForPdf } from '../../../../utils';

describe('Generate CPD Document', () => {
  it('can render cpd document', () => {
    cy.navigateTo(`/v2/applications/${application.get.guid}/loan-details`);
    cy.contains('Individual Application').should('exist');
    cy.clickButton('Actions');
    cy.contains('Generate CPD Document').click();

    cy.contains('Application Summary').should('exist');
    cy.contains('CPD Document').should('exist');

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
    cy.contains('Regular Repayment (Ex AKF)').should('exist');
    cy.contains('Term').should('exist');
    cy.contains('Balloon').should('exist');
    cy.contains('Does the client fit the Target Market Determination for the product?').should('exist');
    cy.contains(
      'Does any party to this application expect any changes to their financial circumstances in the foreseeable future that may affect their ability to repay this loan?'
    ).should('exist');

    cy.contains('Referral Fees').should('exist');
    cy.contains('Will you be paying a referral partner for this deal?').should('exist');
    cy.getByName('payingReferralFees').within(() => {
      cy.contains('Yes').should('have.attr', 'aria-pressed', 'true');
    });
    cy.contains('Referral Partner Name').should('exist');
    cy.contains('Referral Fee Method').should('exist');
    cy.contains('Estimated Amount').should('exist');
  });

  it('hide balloon if not secured product type', () => {
    cy.worker([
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
    cy.contains('Generate CPD Document').click();

    cy.contains('Application Summary').should('exist');
    cy.contains('CPD Document').should('exist');

    cy.contains('Balloon').should('not.exist');
  });

  it('show alert modal for unsaved changes', () => {
    cy.navigateTo(`/v2/applications/${application.get.guid}/loan-details`);
    cy.contains('Individual Application').should('exist');
    cy.clickButton('Actions');
    cy.contains('Generate CPD Document').click();

    cy.contains('Client Preferences and Priorities').should('exist');
    cy.getByName('meetsTargetMarketDetermination').within(() => {
      cy.contains('No').click();
    });

    cy.clickButton('Application Summary');
    cy.contains('Discard Changes').should('exist');
    cy.contains('You have unsaved changes. If you leave this page your changes will not be saved.').should('exist');
    cy.clickButton('Stay On Page');

    cy.clickByData('editClientPreferencesAndPriorities');
    cy.contains('Un-saved Changes').should('exist');
    cy.contains('If you leave this page your changes will be lost.').should('exist');
  });

  it('can update loan details', () => {
    cy.navigateTo(`/v2/applications/${application.get.guid}/loan-details`);
    cy.contains('Individual Application').should('exist');
    cy.clickButton('Actions');
    cy.contains('Generate CPD Document').click();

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

  it('can update cpd document', () => {
    cy.navigateTo(`/v2/applications/${application.get.guid}/loan-details`);
    cy.contains('Individual Application').should('exist');
    cy.clickButton('Actions');
    cy.contains('Generate CPD Document').click();

    cy.contains('Client Preferences and Priorities').should('exist');
    cy.getByName('meetsTargetMarketDetermination').within(() => {
      cy.contains('Yes').should('have.attr', 'aria-pressed', 'true');
    });
    cy.getByName('hasChangingCircumstances').within(() => {
      cy.contains('No').click();
      cy.contains('No').should('have.attr', 'aria-pressed', 'true');
    });
    cy.getByName('payingReferralFees').within(() => {
      cy.contains('Yes').should('have.attr', 'aria-pressed', 'true');
    });
    cy.getByName('referralPartnerName').clear().type('Test Name');
    cy.getByName('referralFeeMethod').within(() => {
      cy.contains('$').should('have.attr', 'aria-pressed', 'true');
    });
    cy.getByName('referralFeeEstimate').clear().type('123');

    cy.worker([
      http.patch(`http://localhost/applications/${application.get.guid}/enablement/cpdd`, () => {
        return HttpResponse.json(cpdd.get);
      }),
    ]);

    cy.clickButton('Save Changes');
    cy.contains('Successfully Update CPDD').should('exist');
  });

  it('can update cpd document with incomplete data', () => {
    cy.navigateTo(`/v2/applications/${application.get.guid}/loan-details`);
    cy.contains('Individual Application').should('exist');
    cy.clickButton('Actions');
    cy.contains('Generate CPD Document').click();

    cy.contains('Client Preferences and Priorities').should('exist');
    cy.getByName('meetsTargetMarketDetermination').within(() => {
      cy.contains('No').click();
      cy.contains('No').should('have.attr', 'aria-pressed', 'true');
    });
    cy.getByName('whyCustomerDoesNotMeetTargetMarket').clear();
    cy.getByName('hasChangingCircumstances').within(() => {
      cy.contains('Yes').click();
      cy.contains('Yes').should('have.attr', 'aria-pressed', 'true');
    });
    cy.getByName('changingCircumstancesDetails').clear();
    cy.getByName('payingReferralFees').within(() => {
      cy.contains('Yes').should('have.attr', 'aria-pressed', 'true');
    });
    cy.getByName('referralPartnerName').clear();
    cy.getByName('referralFeeMethod').within(() => {
      cy.contains('$').should('have.attr', 'aria-pressed', 'true');
    });
    cy.getByName('referralFeeEstimate').clear();

    cy.worker([
      http.patch(`http://localhost/applications/${application.get.guid}/enablement/cpdd`, () => {
        return HttpResponse.json(cpdd.get);
      }),
    ]);

    cy.clickButton('Save Changes');
    cy.contains('Successfully Update CPDD').should('exist');
  });

  it('can generate cpd document', () => {
    const downloadsFolder = Cypress.config('downloadsFolder');
    const fileName = `cpdd-${transformAppNameForPdf(application.get.name)}-${format(new Date(), 'dd_MM_yyyy')}.pdf`;
    const pdfBlob = new Blob(['Mock PDF Content'], { type: 'application/pdf' });

    cy.navigateTo(`/v2/applications/${application.get.guid}/loan-details`);
    cy.contains('Individual Application').should('exist');
    cy.clickButton('Actions');
    cy.contains('Generate CPD Document').click();

    cy.contains('Client Preferences and Priorities').should('exist');
    cy.getByName('meetsTargetMarketDetermination').within(() => {
      cy.contains('Yes').should('have.attr', 'aria-pressed', 'true');
    });
    cy.getByName('hasChangingCircumstances').within(() => {
      cy.contains('No').click();
      cy.contains('No').should('have.attr', 'aria-pressed', 'true');
    });
    cy.getByName('payingReferralFees').within(() => {
      cy.contains('Yes').should('have.attr', 'aria-pressed', 'true');
    });
    cy.getByName('referralPartnerName').clear().type('Test Name');
    cy.getByName('referralFeeMethod').within(() => {
      cy.contains('$').should('have.attr', 'aria-pressed', 'true');
    });
    cy.getByName('referralFeeEstimate').clear().type('123');

    cy.worker([
      http.post(`http://localhost/applications/${application.get.guid}/enablement/cpdd/generate-pdf`, () => {
        return new HttpResponse(pdfBlob, {
          status: 200,
          headers: {
            'Content-Type': 'application/pdf',
            'Content-Disposition': `attachment; filename="${fileName}"`,
          },
        });
      }),
    ]);

    cy.clickButton('Generate CPDD');

    const filePath = `${downloadsFolder}/${fileName}`;

    // ✅ Check if file exists after clicking download
    cy.readFile(filePath, 'binary', { timeout: 10000 }).should((buffer) => {
      expect(buffer.length).to.be.greaterThan(0);
    });
  });
});
