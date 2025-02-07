import { NodifiEnumApplicantType, NodifiEnumValuesApplicationType, NodifiEnumValuesLoanType } from '@/types/enums';
import { application, applicationType } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

describe('Change Application Type', () => {
  beforeEach(() => cy.navigateTo(`/v2/applications/${application.get.guid}/loan-details`));

  it('loads individual not for business secured application with correct options selected', () => {
    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}/enablement/application-type`, () => {
        return HttpResponse.json(applicationType.get.individual.notForBusiness.secured);
      }),
    ]);

    cy.contains('Individual Application').should('exist');
    cy.clickButton('More');
    cy.contains('Change Application Type').click();

    cy.getByData('applicationType-container').within(() => {
      cy.contains('Individual').should('exist');
    });

    cy.getByName('isForBusinessUse').within(() => {
      cy.contains('No').should('have.attr', 'aria-pressed', 'true');
    });

    cy.getByName('loanType').within(() => {
      cy.contains('Asset Finance').should('have.attr', 'aria-pressed', 'true');
    });
  });

  it('loads individual not for business secured application with correct options selected', () => {
    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}/enablement/application-type`, () => {
        return HttpResponse.json(applicationType.get.individual.notForBusiness.unsecured);
      }),
    ]);

    cy.contains('Individual Application').should('exist');
    cy.clickButton('More');
    cy.contains('Change Application Type').click();

    cy.getByData('applicationType-container').within(() => {
      cy.contains('Individual').should('exist');
    });

    cy.getByName('isForBusinessUse').within(() => {
      cy.contains('No').should('have.attr', 'aria-pressed', 'true');
    });

    cy.getByName('loanType').within(() => {
      cy.contains('Personal Loan').should('have.attr', 'aria-pressed', 'true');
    });
  });

  it('loads individual is for business secured application with correct options selected', () => {
    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}/enablement/application-type`, () => {
        return HttpResponse.json(applicationType.get.individual.isForBusiness.secured);
      }),
    ]);

    cy.contains('Individual Application').should('exist');
    cy.clickButton('More');
    cy.contains('Change Application Type').click();

    cy.getByData('applicationType-container').within(() => {
      cy.contains('Individual').should('exist');
    });

    cy.getByName('isForBusinessUse').within(() => {
      cy.contains('Yes').should('have.attr', 'aria-pressed', 'true');
    });

    cy.getByName('loanType').within(() => {
      cy.contains('Equipment Finance').should('have.attr', 'aria-pressed', 'true');
    });
  });

  it('loads individual is for business unsecured application with correct options selected', () => {
    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}/enablement/application-type`, () => {
        return HttpResponse.json(applicationType.get.individual.isForBusiness.unsecured);
      }),
    ]);

    cy.contains('Individual Application').should('exist');
    cy.clickButton('More');
    cy.contains('Change Application Type').click();

    cy.getByData('applicationType-container').within(() => {
      cy.contains('Individual').should('exist');
    });

    cy.getByName('isForBusinessUse').within(() => {
      cy.contains('Yes').should('have.attr', 'aria-pressed', 'true');
    });

    cy.getByName('loanType').within(() => {
      cy.contains('Business Funding').should('have.attr', 'aria-pressed', 'true');
    });
  });

  it('loads secured business application with correct options selected', () => {
    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}`, () => {
        return HttpResponse.json({
          ...application.get,
          applicationType: NodifiEnumValuesApplicationType.CommercialCompany,
          applicantType: NodifiEnumApplicantType.Business,
          isCommercial: true,
          loan: {
            ...application.get.loan,
            loanType: NodifiEnumValuesLoanType.AssetFinance,
          },
        });
      }),
      http.get(`http://localhost/applications/${application.get.guid}/enablement/application-type`, () => {
        return HttpResponse.json(applicationType.get.business.secured);
      }),
    ]);

    cy.contains('Business Application').should('exist');
    cy.clickButton('More');
    cy.contains('Change Application Type').click();

    cy.getByData('applicationType-container').within(() => {
      cy.contains('Business').should('exist');
    });

    cy.getByName('loanType').within(() => {
      cy.contains('Equipment Finance').should('have.attr', 'aria-pressed', 'true');
    });
  });

  it('loads unsecured business application with correct options selected', () => {
    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}`, () => {
        return HttpResponse.json({
          ...application.get,
          applicationType: NodifiEnumValuesApplicationType.CommercialCompany,
          applicantType: NodifiEnumApplicantType.Business,
          isCommercial: true,
          loan: {
            ...application.get.loan,
            loanType: NodifiEnumValuesLoanType.AssetFinance,
          },
        });
      }),
      http.get(`http://localhost/applications/${application.get.guid}/enablement/application-type`, () => {
        return HttpResponse.json(applicationType.get.business.unsecured);
      }),
    ]);

    cy.contains('Business Application').should('exist');
    cy.clickButton('More');
    cy.contains('Change Application Type').click();

    cy.getByData('applicationType-container').within(() => {
      cy.contains('Business').should('exist');
    });

    cy.getByName('loanType').within(() => {
      cy.contains('Business Funding').should('have.attr', 'aria-pressed', 'true');
    });
  });

  it('can change individual not for business secured application to business secured application', () => {
    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}/enablement/application-type`, () => {
        return HttpResponse.json(applicationType.get.individual.notForBusiness.secured);
      }),
    ]);

    cy.clickButton('More');
    cy.contains('Change Application Type').click();

    cy.getByData('applicationType-container').within(() => {
      cy.contains('Individual').click();
    });

    cy.get('[role="listbox"]').within(() => {
      cy.contains('Business').click();
    });

    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}`, () => {
        return HttpResponse.json({
          ...application.get,
          applicationType: NodifiEnumValuesApplicationType.CommercialCompany,
          applicantType: NodifiEnumApplicantType.Business,
          isCommercial: true,
          loan: {
            ...application.get.loan,
            loanType: NodifiEnumValuesLoanType.AssetFinance,
          },
        });
      }),
      http.get(`http://localhost/applications/${application.get.guid}/enablement/application-type`, () => {
        return HttpResponse.json(applicationType.get.business.secured);
      }),
    ]);

    cy.clickButton('Update');

    cy.wait(500);

    cy.contains('Business Application').should('exist');
    cy.clickButton('More');
    cy.contains('Change Application Type').click();

    cy.getByData('applicationType-container').within(() => {
      cy.contains('Business').should('exist');
    });

    cy.getByName('loanType').within(() => {
      cy.contains('Equipment Finance').should('have.attr', 'aria-pressed', 'true');
    });
  });

  it('can change individual not for business secured application to commercial application', () => {
    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}/enablement/application-type`, () => {
        return HttpResponse.json(applicationType.get.individual.notForBusiness.secured);
      }),
    ]);

    cy.clickButton('More');
    cy.contains('Change Application Type').click();

    cy.getByData('applicationType-container').within(() => {
      cy.contains('Individual').click();
    });

    cy.get('[role="listbox"]').within(() => {
      cy.contains('Business').click();
    });

    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}`, () => {
        return HttpResponse.json({
          ...application.get,
          applicationType: NodifiEnumValuesApplicationType.CommercialLending,
          applicantType: NodifiEnumApplicantType.Business,
          isCommercial: true,
          loan: {
            ...application.get.loan,
            loanType: NodifiEnumValuesLoanType.Unknown,
          },
        });
      }),
      http.get(`http://localhost/applications/${application.get.guid}/enablement/application-type`, () => {
        return HttpResponse.json(applicationType.get.commercial);
      }),
    ]);

    cy.clickButton('Update');

    cy.wait(500);

    cy.contains('Commercial Application').should('exist');
    cy.clickButton('More');
    cy.contains('Change Application Type').click();

    cy.getByData('applicationType-container').within(() => {
      cy.contains('Commercial').should('exist');
    });
  });

  it('can change business to individual application', () => {
    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}/enablement/application-type`, () => {
        return HttpResponse.json(applicationType.get.business.secured);
      }),
    ]);

    cy.clickButton('More');
    cy.contains('Change Application Type').click();

    cy.getByData('applicationType-container').within(() => {
      cy.contains('Business').click();
    });

    cy.get('[role="listbox"]').within(() => {
      cy.contains('Commercial').click();
    });

    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}`, () => {
        return HttpResponse.json({
          ...application.get,
          applicationType: NodifiEnumValuesApplicationType.CommercialLending,
          applicantType: NodifiEnumApplicantType.Business,
          isCommercial: true,
          loan: {
            ...application.get.loan,
            loanType: NodifiEnumValuesLoanType.Unknown,
          },
        });
      }),
      http.get(`http://localhost/applications/${application.get.guid}/enablement/application-type`, () => {
        return HttpResponse.json(applicationType.get.commercial);
      }),
    ]);

    cy.clickButton('Update');

    cy.wait(500);

    cy.contains('Commercial Application').should('exist');
    cy.clickButton('More');
    cy.contains('Change Application Type').click();

    cy.getByData('applicationType-container').within(() => {
      cy.contains('Commercial').should('exist');
    });
  });

  it('can change business to individual application', () => {
    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}/enablement/application-type`, () => {
        return HttpResponse.json(applicationType.get.business.secured);
      }),
      http.get(`http://localhost/applications/${application.get.guid}/forms/role-tree/people`, () => {
        return HttpResponse.json([
          {
            id: '266801953756610560',
            kind: {
              id: '4-2',
              name: 'Individual',
            },
            parentKind: {
              id: '4-1',
              name: 'Person',
            },
            name: 'Person 266801953756610560',
            phone: '',
            email: '',
            privacyStatus: 'Not Signed',
            factFindStatus: 'Not Sent',
          },
        ]);
      }),
    ]);

    cy.clickButton('More');
    cy.contains('Change Application Type').click();

    cy.getByData('applicationType-container').within(() => {
      cy.contains('Business').click();
    });

    cy.get('[role="listbox"]').within(() => {
      cy.contains('Individual').click();
    });

    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}`, () => {
        return HttpResponse.json({
          ...application.get,
          applicationType: NodifiEnumValuesApplicationType.ConsumerIndividual,
          applicantType: NodifiEnumApplicantType.Person,
          isCommercial: false,
          loan: {
            ...application.get.loan,
            loanType: NodifiEnumValuesLoanType.AssetFinance,
          },
        });
      }),
      http.get(`http://localhost/applications/${application.get.guid}/enablement/application-type`, () => {
        return HttpResponse.json(applicationType.get.individual.notForBusiness.secured);
      }),
    ]);

    cy.clickButton('Update');
    cy.clickButton('Save');

    cy.wait(500);

    cy.contains('Individual Application').should('exist');
    cy.clickButton('More');
    cy.contains('Change Application Type').click();

    cy.getByData('applicationType-container').within(() => {
      cy.contains('Individual').should('exist');
    });

    cy.getByName('loanType').within(() => {
      cy.contains('Asset Finance').should('have.attr', 'aria-pressed', 'true');
    });
  });

  it.only('can hide the commerical option and for business field on a co-pilot application', () => {
    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}/enablement/application-type`, () => {
        return HttpResponse.json(applicationType.get.business.secured);
      }),
      http.get(`http://localhost/applications/${application.get.guid}`, () => {
        return HttpResponse.json({
          ...application.get,
          isCoPilot: true,
        });
      }),
      http.get(`http://localhost/applications/${application.get.guid}/forms/role-tree/people`, () => {
        return HttpResponse.json([
          {
            id: '266801953756610560',
            kind: {
              id: '4-2',
              name: 'Individual',
            },
            parentKind: {
              id: '4-1',
              name: 'Person',
            },
            name: 'Person 266801953756610560',
            phone: '',
            email: '',
            privacyStatus: 'Not Signed',
            factFindStatus: 'Not Sent',
          },
        ]);
      }),
    ]);

    cy.clickButton('More');
    cy.contains('Change Application Type').click();

    cy.clickByData('applicationType').within(() => {
      cy.contains('Commercial').should('not.exist');
    });

    cy.contains('li', 'Individual').should('exist').click();

    cy.getByName('isForBusinessUse').within(() => {
      cy.get('button').each(($el) => cy.wrap($el).should('be.disabled'));
    });

    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}`, () => {
        return HttpResponse.json({
          ...application.get,
          applicationType: NodifiEnumValuesApplicationType.ConsumerIndividual,
          applicantType: NodifiEnumApplicantType.Person,
          isCommercial: false,
          isCoPilot: true,
          loan: {
            ...application.get.loan,
            isForBusinessUse: true,
            loanType: NodifiEnumValuesLoanType.AssetFinance,
          },
        });
      }),
      http.get(`http://localhost/applications/${application.get.guid}/enablement/application-type`, () => {
        return HttpResponse.json(applicationType.get.individual.isForBusiness.secured);
      }),
    ]);

    cy.clickButton('Update');
    cy.clickButton('Save');

    cy.letItCook();

    cy.contains('Individual Application').should('exist');
    cy.clickButton('More');
    cy.contains('Change Application Type').click();

    cy.getByData('applicationType').within(() => {
      cy.contains('Individual').should('exist');
    });

    cy.getByName('loanType').within(() => {
      cy.contains('Equipment Finance').should('have.attr', 'aria-pressed', 'true');
    });
  });
});
