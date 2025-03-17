import { application, cpdd, loanDetails } from '@cy/fixtures';
import { format } from 'date-fns';
import { HttpResponse, http } from 'msw';

describe('Generate CPD Document', () => {
  beforeEach(() => {
    cy.navigateTo(`/v2/applications/${application.get.guid}/loan-details`);
    cy.contains('Individual Application').should('exist');
    cy.clickButton('More');
    cy.contains('Generate CPD Document').click();
  });

  it('can render cpd document', () => {
    cy.contains('Application Summary').should('exist');
    cy.contains('CPD Document').should('exist');
    cy.contains('Primary Lender').should('exist');
    cy.contains('Client Preferences and Priorities').should('exist');
    cy.contains('Referral Fees').should('exist');
  });

  it('can update loan details', () => {
    cy.clickButton('Edit');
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
    cy.clickButton('Edit');
    cy.getByName('lender').should('have.value', 'Alex Bank');
    cy.getByName('loanReference').should('have.value', 'new reference');
  });

  it('can update cpd document', () => {
    cy.contains('Client Preferences and Priorities').should('exist');
    cy.getByName('recommendationReason').clear().type('Test recommendation');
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

  it('can generate cpd document', () => {
    const downloadsFolder = Cypress.config('downloadsFolder');
    const fileName = `cpdd-${format(new Date(), 'dd_MM_yyyy')}.pdf`;
    const pdfBlob = new Blob(['Mock PDF Content'], { type: 'application/pdf' });

    cy.contains('Client Preferences and Priorities').should('exist');
    cy.getByName('recommendationReason').clear().type('Test recommendation');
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
