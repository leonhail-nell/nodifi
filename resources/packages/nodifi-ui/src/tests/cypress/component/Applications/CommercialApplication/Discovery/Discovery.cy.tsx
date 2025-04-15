import { application, financialScorecardCalculator, roleTree, structure } from '@cy/fixtures';
import {
  CalculatorsEnumsAggregationMethod,
  EnumsApplicationsApplicationFormType,
  NodifiEnumApplicantType,
  NodifiEnumValuesApplicationType,
  NodifiEnumValuesLoanType,
} from '@nodifi/types';
import { format, sub } from 'date-fns';
import { HttpResponse, http } from 'msw';
import { entityTypeOptions, stateOptions } from '../../../../../../constants';

describe('Discovery', () => {
  beforeEach(() => {
    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}`, () => {
        return HttpResponse.json({
          ...application.get,
          applicationType: NodifiEnumValuesApplicationType.CommercialLending,
          applicantType: NodifiEnumApplicantType.Business,
          applicationFormType: EnumsApplicationsApplicationFormType.Commercial,
          isCommercial: true,
          loan: {
            ...application.get.loan,
            loanType: NodifiEnumValuesLoanType.Unknown,
          },
        });
      }),
      http.get(
        `http://localhost/applications/${application.get.guid}/forms/calculators/${financialScorecardCalculator.get.discoveryScorecard.id}`,
        () => {
          return HttpResponse.json(financialScorecardCalculator.get.discoveryScorecard);
        }
      ),
    ]);

    cy.navigateTo(
      `/v2/applications/${application.get.guid}/commercial/discovery/role-tree/${roleTree.get.structures.at(0)?.id}`
    );
  });

  const addEntity = (entityId?: string) => {
    cy.clickButton('Entity');
    cy.contains('Add Entity').should('exist');
    cy.getByName('purpose').clear().type(`Sample Purpose ${entityId}`);
    cy.autocomplete('entityType', Object.values(entityTypeOptions));
    cy.getByName('abn').clear().type('19 619 419 028');
    cy.getByName('legalEntityName').clear().type('NODIFI PTY LTD');
    cy.getByName('businessName').clear().type('Business Test');
    cy.autocomplete('industry', ['0111 - Nursery production (under cover)']);
    cy.clickButton('Show Manual Address');
    cy.getByName('address.streetNumber').clear().type('1234');
    cy.getByName('address.streetName').clear().type('street name');
    cy.getByName('address.streetType').clear().type('street type');
    cy.getByName('address.suburb').clear().type('suburb');
    cy.autocomplete('address.state', Object.values(stateOptions));
    cy.getByName('address.postcode').clear().type('1234');
    cy.getByName('website').clear().type('https://test.website.co');
    cy.getByName('abnRegistrationDate')
      .clear()
      .type(format(sub(new Date(), { years: 18 }), 'dd/MM/yyyy'));
    cy.getByName('gstRegistrationDate')
      .clear()
      .type(format(sub(new Date(), { years: 18 }), 'dd/MM/yyyy'));
    cy.getByName('businessNotes').clear().type('business notes');
    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}`, () => {
        return HttpResponse.json({
          ...application.get,
          applicationType: NodifiEnumValuesApplicationType.CommercialLending,
          applicantType: NodifiEnumApplicantType.Business,
          applicationFormType: EnumsApplicationsApplicationFormType.Commercial,
          isCommercial: true,
          loan: {
            ...application.get.loan,
            loanType: NodifiEnumValuesLoanType.Unknown,
          },
        });
      }),
      http.get(`http://localhost/applications/${application.get.guid}/forms/role-tree/${entityId}`, () => {
        return HttpResponse.json(entityId === structure.get.spv.id ? structure.get.spv : structure.get.anotherSpv);
      }),
    ]);

    cy.clickByData('primaryAction');
    cy.contains(`Sample Purpose ${entityId}`).should('exist');
  };

  const showConsolidatedGroupPage = () => {
    cy.contains('Consolidated Group').should('exist');
    cy.contains('Consolidated Group').click();
    cy.contains('Consolidated Lending Group').should('exist');
    cy.contains('Primary Entity and Additional Entities').should('exist');
    cy.contains('Financials').should('exist');
    cy.contains('Financial Analysis').should('exist');
    cy.contains('Summarised Financials').should('exist');
  };

  const showSummariseFinancialsDrawer = () => {
    cy.clickButton('Configure Summarised Financials');
    cy.contains('Method').should('exist');
    cy.contains('Financial Data').should('exist');
  };

  it('can render the discovery step', () => {
    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}`, () => {
        return HttpResponse.json({
          ...application.get,
          applicationType: NodifiEnumValuesApplicationType.CommercialLending,
          applicantType: NodifiEnumApplicantType.Business,
          applicationFormType: EnumsApplicationsApplicationFormType.Commercial,
          isCommercial: true,
          loan: {
            ...application.get.loan,
            loanType: NodifiEnumValuesLoanType.Unknown,
          },
        });
      }),
      http.get(`http://localhost/applications/${application.get.guid}/forms/role-tree`, () => {
        return HttpResponse.json(roleTree.get);
      }),
    ]);

    cy.navigateTo(`/v2/applications/${application.get.guid}/commercial/discovery`);

    cy.contains('h6', 'Primary Entity').should('exist');
  });

  it('shows the consolidated group scorecard for automatic aggregation method', () => {
    addEntity(roleTree.get.structures.at(1)?.id);
    showConsolidatedGroupPage();
    showSummariseFinancialsDrawer();
    cy.getByName('method').should('have.value', CalculatorsEnumsAggregationMethod.Automatic);
    cy.getByName('dataSource').within(() => {
      cy.contains('All').should('have.attr', 'aria-pressed', 'true');
    });
  });

  it('saves the consolidated group scorecard for automatic aggregation method', () => {
    addEntity(roleTree.get.structures.at(1)?.id);
    showConsolidatedGroupPage();
    showSummariseFinancialsDrawer();
    cy.getByName('method').should('have.value', CalculatorsEnumsAggregationMethod.Automatic);
    cy.getByName('dataSource').within(() => {
      cy.contains('All').should('have.attr', 'aria-pressed', 'true');
    });
    cy.clickByName('save-summarised-financials');
    cy.contains('Financials').should('exist');
    cy.contains('Financial Analysis').should('exist');
    cy.contains('Summarised Financials').should('exist');
    showSummariseFinancialsDrawer();
    cy.getByName('method').should('have.value', CalculatorsEnumsAggregationMethod.Automatic);
    cy.getByName('dataSource').within(() => {
      cy.contains('All').should('have.attr', 'aria-pressed', 'true');
    });
  });

  it('saves the consolidated group scorecard for manual aggregation method', () => {
    addEntity(roleTree.get.structures.at(1)?.id);
    showConsolidatedGroupPage();
    showSummariseFinancialsDrawer();
    cy.getByName('method').should('have.value', CalculatorsEnumsAggregationMethod.Automatic);
    cy.getByName('dataSource').within(() => {
      cy.contains('All').should('have.attr', 'aria-pressed', 'true');
    });
    cy.contains('Manually Input Data').click();
    cy.getByName('dataSource').should('not.exist');

    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}`, () => {
        return HttpResponse.json({
          ...application.get,
          applicationType: NodifiEnumValuesApplicationType.CommercialLending,
          applicantType: NodifiEnumApplicantType.Business,
          applicationFormType: EnumsApplicationsApplicationFormType.Commercial,
          isCommercial: true,
          loan: {
            ...application.get.loan,
            loanType: NodifiEnumValuesLoanType.Unknown,
          },
        });
      }),
      http.get(
        `http://localhost/applications/${application.get.guid}/forms/calculators/${financialScorecardCalculator.get.discoveryScorecard.id}`,
        () => {
          return HttpResponse.json({
            ...financialScorecardCalculator.get,
            aggregateChildren: [],
            aggregationMethod: 'manual',
          });
        }
      ),
    ]);

    cy.clickByName('save-summarised-financials');
    cy.contains('Financials').should('exist');
    cy.contains('Financial Analysis').should('exist');
    cy.contains('Summarised Financials').should('exist');
    cy.clickButton('Configure Summarised Financials');
    cy.getByName('method').last().should('be.checked');
    cy.getByName('dataSource').should('not.exist');
  });

  it('shows the consolidated group scorecard manual select data source option', () => {
    addEntity(roleTree.get.structures.at(1)?.id);
    showConsolidatedGroupPage();
    showSummariseFinancialsDrawer();
    cy.getByName('method').should('have.value', CalculatorsEnumsAggregationMethod.Automatic);
    cy.getByName('dataSource').within(() => {
      cy.contains('Manual').click();
    });
    cy.getByName('dataSource').within(() => {
      cy.contains('Manual').should('have.attr', 'aria-pressed', 'true');
    });
    cy.contains('Primary Entity').should('exist');
    cy.contains(`Sample Purpose ${roleTree.get.structures.at(1)?.id}`).should('exist');
    cy.contains(`Sample Purpose ${roleTree.get.structures.at(2)?.id}`).should('exist');
  });

  it('saves the consolidated group scorecard manual select data source option', () => {
    addEntity(roleTree.get.structures.at(1)?.id);
    showConsolidatedGroupPage();
    showSummariseFinancialsDrawer();
    cy.getByName('method').should('have.value', CalculatorsEnumsAggregationMethod.Automatic);
    cy.getByName('dataSource').within(() => {
      cy.contains('Manual').click();
    });
    cy.getByName('dataSource').within(() => {
      cy.contains('Manual').should('have.attr', 'aria-pressed', 'true');
    });

    cy.getByData('data-source-manual-options').within(() => {
      cy.contains('Primary Entity').should('exist');
      cy.contains('Primary Entity').click();
      cy.contains(`Business ${roleTree.get.structures.at(1)?.id}`).should('exist');
      cy.contains(`Business ${roleTree.get.structures.at(1)?.id}`).click();
      cy.contains(`Business ${roleTree.get.structures.at(2)?.id}`).should('exist');
    });

    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}`, () => {
        return HttpResponse.json({
          ...application.get,
          applicationType: NodifiEnumValuesApplicationType.CommercialLending,
          applicantType: NodifiEnumApplicantType.Business,
          applicationFormType: EnumsApplicationsApplicationFormType.Commercial,
          isCommercial: true,
          loan: {
            ...application.get.loan,
            loanType: NodifiEnumValuesLoanType.Unknown,
          },
        });
      }),
      http.get(
        `http://localhost/applications/${application.get.guid}/forms/calculators/${financialScorecardCalculator.get.discoveryScorecard.id}`,
        () => {
          return HttpResponse.json({
            ...financialScorecardCalculator.get,
            aggregateChildren: ['275389327827951616', '275389383461421056'],
            dataSource: 'manual',
          });
        }
      ),
    ]);

    cy.clickByName('save-summarised-financials');
    cy.contains('Financials').should('exist');
    cy.contains('Financial Analysis').should('exist');
    cy.contains('Summarised Financials').should('exist');
    showSummariseFinancialsDrawer();
    cy.getByName('method').should('have.value', CalculatorsEnumsAggregationMethod.Automatic);
    cy.getByName('dataSource').within(() => {
      cy.contains('Manual').should('have.attr', 'aria-pressed', 'true');
    });
  });

  it('automatically adds spv to consolidated group scorecard after adding spv', () => {
    addEntity(roleTree.get.structures.at(1)?.id);
    showConsolidatedGroupPage();
    showSummariseFinancialsDrawer();
    cy.getByName('method').should('have.value', CalculatorsEnumsAggregationMethod.Automatic);
    cy.getByName('dataSource').within(() => {
      cy.contains('All').should('have.attr', 'aria-pressed', 'true');
    });

    cy.clickByName('save-summarised-financials');
    cy.contains('Financials').should('exist');
    cy.contains('Financial Analysis').should('exist');
    cy.contains('Summarised Financials').should('exist');

    addEntity(roleTree.get.structures.at(2)?.id);
    showConsolidatedGroupPage();
    showSummariseFinancialsDrawer();
    cy.getByName('method').should('have.value', CalculatorsEnumsAggregationMethod.Automatic);
    cy.getByName('dataSource').within(() => {
      cy.contains('All').should('have.attr', 'aria-pressed', 'true');
    });

    cy.clickByName('save-summarised-financials');
    cy.contains('Financials').should('exist');
    cy.contains('Financial Analysis').should('exist');
    cy.contains('Summarised Financials').should('exist');
  });

  it('cannot add entity to consolidated group scorecard when there is no business entity selected', () => {
    addEntity(roleTree.get.structures.at(1)?.id);
    showConsolidatedGroupPage();
    showSummariseFinancialsDrawer();
    cy.getByName('method').should('have.value', CalculatorsEnumsAggregationMethod.Automatic);
    cy.getByName('dataSource').within(() => {
      cy.contains('All').should('have.attr', 'aria-pressed', 'true');
      cy.contains('Manual').click();
    });
    cy.clickByName('save-summarised-financials');
    cy.contains('Please select one or more businesses').should('exist');
  });

  it('can update the spv purpose', () => {
    addEntity(roleTree.get.structures.at(1)?.id);

    cy.clickByData('editSPVPurposeIcon');
    cy.contains('Edit Purpose').should('exist');
    cy.contains('Please enter a purpose for the additional entity.').should('exist');
    cy.getByName('purpose')
      .should('have.value', `Sample Purpose ${roleTree.get.structures.at(1)?.id}`)
      .should('exist');
    cy.getByName('purpose').clear().type('New Purpose');

    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}`, () => {
        return HttpResponse.json({
          ...application.get,
          applicationType: NodifiEnumValuesApplicationType.CommercialLending,
          applicantType: NodifiEnumApplicantType.Business,
          applicationFormType: EnumsApplicationsApplicationFormType.Commercial,
          isCommercial: true,
          loan: {
            ...application.get.loan,
            loanType: NodifiEnumValuesLoanType.Unknown,
          },
        });
      }),
      http.get(
        `http://localhost/applications/${application.get.guid}/forms/role-tree/${roleTree.get.structures.at(1)?.id}`,
        () => {
          return HttpResponse.json({
            ...structure.get.spv,
            meta: { purpose: 'New Purpose', consolidatedGroupName: '', applicationType: 'Commercial - Lending' },
          });
        }
      ),
      http.patch(
        `http://localhost/applications/${application.get.guid}/forms/role-tree/spv/${roleTree.get.structures.at(1)?.id}`,
        () => {
          return HttpResponse.json(structure.get.spv);
        }
      ),
    ]);

    cy.clickByData('primary-action');
    cy.contains('New Purpose').should('exist');
  });
});
