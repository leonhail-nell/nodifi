import { application, assetsAndLiabilities, financialScorecardCalculator, person, roleTree } from '@cy/fixtures';
import {
  EnumsApplicationsApplicationFormType,
  NodifiEnumApplicantType,
  NodifiEnumValuesApplicationType,
  NodifiEnumValuesLoanType,
} from '@nodifi/types';
import { format, sub } from 'date-fns';
import { HttpResponse, http } from 'msw';

describe('Assets and Liabilities', () => {
  beforeEach(() => {
    cy.navigateTo(`/v2/applications/${application.get.guid}/individual/assets-and-liabilities/${person.initial.id}`);
  });

  it('can add an asset', () => {
    cy.getByData('page-loader').should('not.exist');

    cy.clickButton('Add');

    cy.wait(1000);

    cy.getByData('type-selector').within(() => {
      cy.contains('Asset').click({ force: true });
      cy.wait(500);
      cy.containsExact('Cash in Bank').click({ force: true });
      cy.wait(500);
      cy.containsExact('Business Account').click({ force: true });
    });

    cy.getByData('page-loader').should('not.exist');

    cy.contains('h2', 'Add Record').should('exist');
    cy.contains('Cash In Bank - Business Account').should('exist');
    cy.contains('Asset Details').should('exist');

    cy.getByName('value').clear().type('200000');
    cy.autocomplete('financialInstitution', ['Bank Of South Australia']);

    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}/forms/assets-liabilities`, () => {
        return HttpResponse.json(assetsAndLiabilities.get);
      }),
      http.post(`http://localhost/applications/${application.get.guid}/forms/assets-liabilities/assets`, () => {
        return HttpResponse.json(assetsAndLiabilities.assets.post);
      }),
    ]);

    cy.clickByData('primaryAction');
    cy.contains('Successfully added asset').should('exist');

    cy.contains('Cash in Bank').should('exist');
    cy.contains('Cash in Bank').click();
    cy.contains('$200,000.00').should('exist');
    cy.contains('Bank Of South Australia').should('exist');
  });

  it('can add asset and liabilities', () => {
    cy.getByData('page-loader').should('not.exist');

    cy.clickButton('Add');

    cy.wait(1000);

    cy.getByData('type-selector').within(() => {
      cy.contains('Asset').click({ force: true });
      cy.wait(500);
      cy.containsExact('Vehicle - Other').click({ force: true });
      cy.wait(500);
      cy.containsExact('Boat').click({ force: true });
    });

    cy.getByData('page-loader').should('not.exist');

    cy.contains('h2', 'Add Record').should('exist');
    cy.contains('Vehicle Other - Boat').should('exist');
    cy.contains('Asset Details').should('exist');

    cy.getByName('value').clear().type('34343');
    cy.getByName('year').clear().type('2024');
    cy.getByName('make').clear().type('test');
    cy.getByName('model').clear().type('test');

    cy.clickButton('Liability');
    cy.getByName('liability.amountOwing').clear().type('2333');
    cy.getByName('liability.amountFinanced').clear().type('233');
    cy.autocomplete('liability.financialInstitution', ['Bank Of South Australia']);
    cy.getByName('liability.toBePaidOut').within(() => {
      cy.clickButton('No');
    });
    cy.getByName('liability.paymentAmount').clear().type('2333');
    cy.autocomplete('liability.paymentFrequency', ['Monthly']);

    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}/forms/assets-liabilities`, () => {
        return HttpResponse.json(assetsAndLiabilities.get);
      }),
      http.post(`http://localhost/applications/${application.get.guid}/forms/assets-liabilities/assets`, () => {
        return HttpResponse.json(assetsAndLiabilities.assets.post);
      }),
    ]);

    cy.clickByData('primaryAction');
    cy.contains('Successfully added asset').should('exist');

    cy.getByData('asset-liabilities-table').within(() => {
      cy.contains('td', 'Vehicles').should('exist');
      cy.contains('td', '$34,343.00').should('exist');
      cy.contains('td', '$233.00').should('exist');
      cy.contains('td', '$233.00').should('exist');
      cy.contains('td', '$2,333.00').should('exist');
      cy.contains('td', 'Vehicles').should('exist');

      cy.contains('td', 'Vehicles').click();
      cy.contains('p', 'Boat').should('exist');
      cy.contains('span', '2024 test test').should('exist');
      cy.contains('span', 'Bank Of South Australia').should('exist');
    });
  });

  it('can add liability', () => {
    cy.getByData('page-loader').should('not.exist');

    cy.clickButton('Add');

    cy.wait(1000);

    cy.getByData('type-selector').within(() => {
      cy.contains('Unsecured Liability').click({ force: true });
      cy.wait(500);
      cy.containsExact('Other Liability').click({ force: true });
      cy.wait(500);
      cy.containsExact('HECS-HELP').click({ force: true });
    });

    cy.getByData('page-loader').should('not.exist');

    cy.contains('h2', 'Add Record').should('exist');
    cy.contains('HECS-HELP - Other Liability').should('exist');
    cy.contains('Liability Details').should('exist');

    cy.getByName('amountOwing').clear().type('2333');
    cy.getByName('toBePaidOut').within(() => {
      cy.clickButton('Yes');
    });
    cy.getByName('paymentAmount').clear().type('233');
    cy.autocomplete('paymentFrequency', ['Monthly']);

    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}/forms/assets-liabilities`, () => {
        return HttpResponse.json(assetsAndLiabilities.get);
      }),
      http.post(`http://localhost/applications/${application.get.guid}/forms/assets-liabilities/liabilities`, () => {
        return HttpResponse.json(assetsAndLiabilities.liability.post);
      }),
    ]);

    cy.clickByData('primaryAction');

    cy.contains('Successfully added liability').should('exist');

    cy.getByData('asset-liabilities-table').within(() => {
      cy.contains('td', 'Other Liabilities').should('exist');
      cy.contains('td', '$2,333.00').should('exist');
      cy.contains('td', '$233.00').should('exist');

      cy.contains('td', 'Other Liabilities').click();
      cy.contains('p', 'HECS-HELP').should('exist');
    });
  });

  it('can add unsecured liability', () => {
    cy.navigateTo(`/v2/applications/${application.get.guid}/individual/assets-and-liabilities/${person.initial.id}`);

    cy.getByData('page-loader').should('not.exist');

    cy.clickButton('Add');

    cy.wait(1000);

    cy.getByData('type-selector').within(() => {
      cy.contains('Unsecured Liability').click({ force: true });
      cy.wait(500);
      cy.containsExact('Other Liability').click({ force: true });
      cy.wait(500);
      cy.containsExact('HECS-HELP').click({ force: true });
    });

    cy.getByData('page-loader').should('not.exist');

    cy.contains('h2', 'Add Record').should('exist');
    cy.contains('HECS-HELP - Other Liability').should('exist');
    cy.contains('Liability Details').should('exist');

    cy.getByName('amountOwing').clear().type('2333');
    cy.getByName('toBePaidOut').within(() => {
      cy.clickButton('Yes');
    });
    cy.getByName('paymentAmount').clear().type('233');
    cy.autocomplete('paymentFrequency', ['Monthly']);

    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}/forms/assets-liabilities`, () => {
        return HttpResponse.json(assetsAndLiabilities.get);
      }),
      http.post(`http://localhost/applications/${application.get.guid}/forms/assets-liabilities/liabilities`, () => {
        return HttpResponse.json(assetsAndLiabilities.liability.post);
      }),
    ]);

    cy.clickByData('primaryAction');

    cy.getByData('asset-liabilities-table').within(() => {
      cy.contains('td', 'Other Liabilities').should('exist');
      cy.contains('td', '$2,333.00').should('exist');
      cy.contains('td', '$233.00').should('exist');

      cy.contains('td', 'Other Liabilities').click();
      cy.contains('p', 'HECS-HELP').should('exist');
    });

    cy.clickButton('Add');

    cy.wait(1000);

    cy.getByData('type-selector').within(() => {
      cy.contains('Unsecured Liability').click({ force: true });
      cy.wait(500);
      cy.containsExact('Cards & Credit').click({ force: true });
      cy.wait(500);
      cy.containsExact('Line of Credit - Unsecured').click({ force: true });
    });

    cy.getByData('page-loader').should('not.exist');

    cy.contains('h2', 'Add Record').should('exist');
    cy.contains('Cards & Credit - Unsecured Line of Credit').should('exist');
    cy.contains('Liability Details').should('exist');

    cy.getByName('amountOwing').clear().type('2332');
    cy.getByName('creditLimit').clear().type('6000');
    cy.autocomplete('financialInstitution', ['AMP']);
    cy.getByName('toBePaidOut').within(() => {
      cy.clickButton('No');
    });
    cy.getByName('paymentAmount').clear().type('233');
    cy.autocomplete('paymentFrequency', ['Monthly']);

    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}/forms/assets-liabilities`, () => {
        return HttpResponse.json(assetsAndLiabilities.get);
      }),
      http.post(`http://localhost/applications/${application.get.guid}/forms/assets-liabilities/liabilities`, () => {
        return HttpResponse.json(assetsAndLiabilities.liability.post);
      }),
    ]);

    cy.clickByData('primaryAction');

    cy.getByData('asset-liabilities-table').within(() => {
      cy.contains('td', 'Cards & Credit').should('exist');
      cy.contains('td', '$2,332.00').should('exist');
      cy.contains('td', '$233.00').should('exist');

      cy.contains('td', 'Cards & Credit').click();
      cy.contains('p', 'Line of Credit - Unsecured').should('exist');
    });
  });

  it('can add property asset', () => {
    cy.getByData('page-loader').should('not.exist');

    cy.clickButton('Add');

    cy.wait(1000);

    cy.getByData('type-selector').within(() => {
      cy.contains('Asset').click({ force: true });
      cy.wait(500);
      cy.containsExact('Property - Investment').click({ force: true });
    });

    cy.getByData('page-loader').should('not.exist');

    cy.contains('h2', 'Add Record').should('exist');
    cy.contains('Property Investment - Investment Property').should('exist');
    cy.contains('Asset Details').should('exist');

    cy.getByName('value').clear().type('34343');

    cy.contains('Show Manual Address').click();
    cy.getByName('address.streetNumber').clear().type('14');
    cy.getByName('address.streetName').clear().type('Lightsview');
    cy.getByName('address.streetType').clear().type('Avenue');
    cy.getByName('address.suburb').clear().type('Lightsview');
    cy.getByName('address.state').clear().type('South Australia');
    cy.getByName('address.postcode').clear().type('5085');

    cy.contains('Liability Details').should('exist');
    cy.clickButton('Line Of Credit - Secured');
    cy.getByName(`liabilities.${0}.amountOwing`).clear().type('2342');
    cy.getByName(`liabilities.${0}.amountFinanced`).clear().type('233');
    cy.autocomplete(`liabilities.${0}.financialInstitution`, ['AMP']);
    cy.getByName(`liabilities.${0}.toBePaidOut`).within(() => {
      cy.clickButton('Yes');
    });
    cy.getByName(`liabilities.${0}.paymentAmount`).clear().type('2333');
    cy.autocomplete(`liabilities.${0}.paymentFrequency`, ['Monthly']);

    cy.clickButton('Mortgage - Investment');
    cy.getByName(`liabilities.${0}.amountOwing`).clear().type('12000');
    cy.getByName(`liabilities.${0}.amountFinanced`).clear().type('1000');
    cy.autocomplete(`liabilities.${0}.financialInstitution`, ['Afterpay']);
    cy.getByName(`liabilities.${0}.toBePaidOut`).within(() => {
      cy.clickButton('No');
    });
    cy.getByName(`liabilities.${0}.paymentAmount`).clear().type('100');
    cy.autocomplete(`liabilities.${0}.paymentFrequency`, ['Weekly']);

    cy.contains('Income Details').should('exist');
    cy.clickButton('Rental Income');
    cy.getByName('income.start')
      .clear()
      .type(format(sub(new Date(), { months: 5 }), 'dd/MM/yyyy'));
    cy.getByName('income.amount').clear().type('1000');
    cy.autocomplete('income.frequency', ['Monthly']);

    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}/forms/assets-liabilities`, () => {
        return HttpResponse.json(assetsAndLiabilities.get);
      }),
      http.post(
        `http://localhost/applications/${application.get.guid}/forms/assets-liabilities/investment-properties`,
        () => {
          return HttpResponse.json(assetsAndLiabilities.assets.post);
        }
      ),
    ]);

    cy.clickByData('primaryAction');
    cy.contains('Successfully added asset').should('exist');

    cy.getByData('asset-liabilities-table').within(() => {
      cy.contains('td', 'Property').should('exist');
      cy.contains('td', '$34,343.00').should('exist');
      cy.contains('td', '$1,233.00').should('exist');
      cy.contains('td', '$14,342.00').should('exist');
      cy.contains('td', '$2,766.33').should('exist');
      cy.contains('td', 'Property').click();
      cy.contains('Splits').should('exist');
      cy.contains('p', 'AMP').should('exist');
      cy.contains('p', 'Afterpay').should('exist');
    });
  });

  it('can add asset and reset form for new entry', () => {
    cy.navigateTo(`/v2/applications/${application.get.guid}/individual/assets-and-liabilities/${person.initial.id}`);

    cy.getByData('page-loader').should('not.exist');

    cy.clickButton('Add');

    cy.wait(1000);

    cy.getByData('type-selector').within(() => {
      cy.contains('Asset').click({ force: true });
      cy.wait(500);
      cy.containsExact('Cash in Bank').click({ force: true });
      cy.wait(500);
      cy.containsExact('Business Account').click({ force: true });
    });

    cy.getByData('page-loader').should('not.exist');

    cy.contains('h2', 'Add Record').should('exist');
    cy.contains('Cash In Bank - Business Account').should('exist');
    cy.contains('Asset Details').should('exist');

    cy.getByName('value').clear().type('200000');
    cy.autocomplete('financialInstitution', ['Bank Of South Australia']);

    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}/forms/assets-liabilities`, () => {
        return HttpResponse.json(assetsAndLiabilities.get);
      }),
      http.post(`http://localhost/applications/${application.get.guid}/forms/assets-liabilities/assets`, () => {
        return HttpResponse.json(assetsAndLiabilities.assets.post);
      }),
    ]);

    cy.clickByData('quaternaryAction');
    cy.contains('Successfully added asset').should('exist');

    cy.contains('Successfully added asset').should('exist');
    cy.contains('Add Asset or Liability').should('exist');
  });

  it('can update asset and reset form for new entry', () => {
    cy.navigateTo(`/v2/applications/${application.get.guid}/individual/assets-and-liabilities/${person.initial.id}`);

    cy.getByData('page-loader').should('not.exist');

    cy.wait(500);

    cy.worker([
      http.get(
        `http://localhost/applications/${application.get.guid}/forms/assets-liabilities/assets/${assetsAndLiabilities.assets.get.id}`,
        () => {
          return HttpResponse.json(assetsAndLiabilities.assets.get);
        }
      ),
    ]);

    cy.getByData('asset-liabilities-table').within(() => {
      cy.contains('td', 'Cash in Bank').should('exist');
      cy.contains('td', 'Cash in Bank').click();
      cy.contains('p', 'Business Account').should('exist');
      cy.contains('p', 'Business Account').click();
    });

    cy.getByData('page-loader').should('not.exist');

    cy.contains('Cash In Bank - Business Account').should('exist');
    cy.contains('Asset Details').should('exist');

    cy.getByName('value').clear().type('130000');
    cy.autocomplete('financialInstitution', ['AMP']);

    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}/forms/assets-liabilities`, () => {
        return HttpResponse.json(assetsAndLiabilities.get);
      }),
      http.patch(
        `http://localhost/applications/${application.get.guid}/forms/assets-liabilities/assets/${assetsAndLiabilities.assets.patch.id}`,
        () => {
          return HttpResponse.json(assetsAndLiabilities.assets.patch);
        }
      ),
    ]);

    cy.clickByData('quaternaryAction');
    cy.contains('Successfully updated asset').should('exist');

    cy.contains('Add Asset or Liability').should('exist');
  });

  it('hide save and new button for commercial lending application', () => {
    const nodeId = roleTree.get.structures.at(0)?.children?.at(0)?.children.at(0)?.id;
    const entityId = roleTree.get.structures.at(0)?.children?.at(0)?.children.at(0)?.entity.id;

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
      http.get(`http://localhost/applications/${application.get.guid}/forms/role-tree/${nodeId}`, () => {
        return HttpResponse.json(roleTree.get.structures.at(0)?.children?.at(0)?.children.at(0));
      }),
      http.get(
        `http://localhost/applications/${application.get.guid}/forms/assets-liabilities/people/${entityId}`,
        () => {
          return HttpResponse.json(assetsAndLiabilities.get.primary);
        }
      ),
    ]);

    cy.navigateTo(
      `/v2/applications/${application.get.guid}/commercial/discovery/role-tree/${roleTree.get.structures.at(0)?.id}/${nodeId}/assets-and-liabilities`
    );

    cy.wait(500);

    cy.getByData('page-loader').should('not.exist');

    cy.clickButton('Add');
    cy.getByData('type-selector').within(() => {
      cy.contains('Asset').click({ force: true });
      cy.wait(500);
      cy.containsExact('Cash in Bank').click({ force: true });
      cy.wait(500);
      cy.containsExact('Business Account').click({ force: true });
    });

    cy.getByData('page-loader').should('not.exist');
    cy.contains('Save & New').should('not.exist');

    cy.clickButton('Cancel');

    cy.worker([
      http.get(
        `http://localhost/applications/${application.get.guid}/forms/assets-liabilities/assets/${assetsAndLiabilities.assets.get.id}`,
        () => {
          return HttpResponse.json(assetsAndLiabilities.assets.get);
        }
      ),
    ]);

    cy.getByData('asset-liabilities-table').within(() => {
      cy.contains('td', 'Cash in Bank').should('exist');
      cy.contains('td', 'Cash in Bank').click();
      cy.contains('p', 'Business Account').should('exist');
      cy.contains('p', 'Business Account').click();
    });

    cy.wait(500);
    cy.getByData('page-loader').should('not.exist');

    cy.contains('Save & New').should('not.exist');
  });

  it('can see the generate statement of position button disabled when no individuals assets & liabilities', () => {
    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}/forms/assets-liabilities`, () => {
        return HttpResponse.json(assetsAndLiabilities.empty);
      }),
    ]);

    cy.navigateTo(`/v2/applications/${application.get.guid}/individual/assets-and-liabilities/${person.initial.id}`);

    cy.getByData('page-loader').should('not.exist');

    cy.contains('button', 'Generate SOP').should('be.disabled');
  });

  it('can see the generate statement of position button active when at least one individual assets & liabilities set but throws an error', () => {
    cy.navigateTo(`/v2/applications/${application.get.guid}/individual/assets-and-liabilities/${person.initial.id}`);

    cy.getByData('page-loader').should('not.exist');

    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}/forms/assets-liabilities`, () => {
        return HttpResponse.json(assetsAndLiabilities.get);
      }),
    ]);

    cy.clickButton('Generate SOP');
    cy.contains('Failed to download PDF').should('exist');
  });

  it('can navigate back to type selector when adding asset', () => {
    cy.navigateTo(`/v2/applications/${application.get.guid}/individual/assets-and-liabilities/${person.initial.id}`);

    cy.getByData('page-loader').should('not.exist');

    cy.clickButton('Add');

    cy.wait(1000);

    cy.getByData('type-selector').within(() => {
      cy.contains('Asset').click({ force: true });
      cy.wait(500);
      cy.containsExact('Cash in Bank').click({ force: true });
      cy.wait(500);
      cy.containsExact('Business Account').click({ force: true });
    });

    cy.getByData('page-loader').should('not.exist');

    cy.clickButton('Assets & Liabilities');

    cy.getByData('type-selector').should('exist');
  });

  it('display correct totals for assets and liabilities', () => {
    cy.getByData('page-loader').should('not.exist');

    cy.wait(500);

    cy.contains('td', 'Total').should('exist');
    cy.contains('td', '$268,686.00').should('exist');
    cy.contains('td', '$1,466.00').should('exist');
    cy.contains('td', '$19,007.00').should('exist');
    cy.contains('td', '$5,565.30').should('exist');
  });

  it('shows the option to merge unmapped liability on an Owner Occupied asset which can add each liability to the form', () => {
    cy.worker([
      http.get(
        `http://localhost/applications/${application.get.guid}/forms/assets-liabilities/liabilities/unmapped`,
        () => {
          return HttpResponse.json(assetsAndLiabilities.liabilities.ownerOccupied);
        }
      ),
    ]);

    cy.getByData('page-loader').should('not.exist');

    cy.clickButton('Add');

    cy.wait(1000);

    cy.getByData('type-selector').within(() => {
      cy.contains('Asset').click({ force: true });
      cy.wait(500);
      cy.containsExact('Property - Owner Occupied').click({ force: true });
    });

    cy.getByData('page-loader').should('not.exist');

    cy.getByData('unmapped-liabilities-table')
      .should('exist')
      .within(() => {
        cy.get('tbody').should('exist');
        cy.get('tbody').children().should('have.length', 2);
        cy.contains('Owner-Occupied Mortgage').should('exist');
        cy.clickButton('Merge');
        cy.get('tbody').children().should('have.length', 1);
        cy.clickButton('Merge');
      });

    cy.getByData('unmapped-liabilities-table').should('not.exist');

    cy.contains('Liability Details').should('exist');
    cy.getByName(`liabilities.${0}.amountOwing`).should('have.value', '200,000');
    cy.getByName(`liabilities.${0}.amountFinanced`).should('have.value', '400,000');
    cy.getByName(`liabilities.${0}.paymentAmount`).should('have.value', '2,000');

    cy.getByName(`liabilities.${1}.amountOwing`).should('have.value', '400,000');
    cy.getByName(`liabilities.${1}.amountFinanced`).should('have.value', '500,000');
    cy.getByName(`liabilities.${1}.paymentAmount`).should('have.value', '4,000');
  });

  it('shows the option to merge unmapped liability on an Investment Property asset which can add each liability to the form', () => {
    cy.worker([
      http.get(
        `http://localhost/applications/${application.get.guid}/forms/assets-liabilities/liabilities/unmapped`,
        () => {
          return HttpResponse.json(assetsAndLiabilities.liabilities.investmentProperty);
        }
      ),
    ]);

    cy.getByData('page-loader').should('not.exist');

    cy.clickButton('Add');

    cy.wait(1000);

    cy.getByData('type-selector').within(() => {
      cy.contains('Asset').click({ force: true });
      cy.wait(500);
      cy.containsExact('Property - Investment').click({ force: true });
    });

    cy.getByData('page-loader').should('not.exist');

    cy.getByData('unmapped-liabilities-table')
      .should('exist')
      .within(() => {
        cy.get('tbody').should('exist');
        cy.get('tbody').children().should('have.length', 2);
        cy.contains('Mortgage - Investment').should('exist');
        cy.contains('Line Of Credit - Secured').should('exist');
        cy.clickButton('Merge');
        cy.get('tbody').children().should('have.length', 1);
        cy.clickButton('Merge');
      });

    cy.getByData('unmapped-liabilities-table').should('not.exist');

    cy.contains('Liability Details').should('exist');
    cy.getByName(`liabilities.${0}.amountOwing`).should('have.value', '200,000');
    cy.getByName(`liabilities.${0}.amountFinanced`).should('have.value', '400,000');
    cy.getByName(`liabilities.${0}.paymentAmount`).should('have.value', '2,000');

    cy.getByName(`liabilities.${1}.amountOwing`).should('have.value', '400,000');
    cy.getByName(`liabilities.${1}.amountFinanced`).should('have.value', '500,000');
    cy.getByName(`liabilities.${1}.paymentAmount`).should('have.value', '4,000');
  });

  it('shows the option to merge unmapped liability on an Motor Vehicle asset which will add the liability to the form', () => {
    cy.worker([
      http.get(
        `http://localhost/applications/${application.get.guid}/forms/assets-liabilities/liabilities/unmapped`,
        () => {
          return HttpResponse.json(assetsAndLiabilities.liabilities.motorVehicle);
        }
      ),
    ]);

    cy.getByData('page-loader').should('not.exist');

    cy.clickButton('Add');

    cy.wait(1000);

    cy.getByData('type-selector').within(() => {
      cy.contains('Asset').click({ force: true });
      cy.wait(500);
      cy.containsExact('Vehicle - Motor').click({ force: true });
    });

    cy.getByData('page-loader').should('not.exist');

    cy.getByData('unmapped-liabilities-table')
      .should('exist')
      .within(() => {
        cy.get('tbody').should('exist');
        cy.get('tbody').children().should('have.length', 2);
        cy.contains('Car Loan').should('exist');
        cy.contains('Novated Lease').should('exist');
        cy.clickButton('Merge');
      });

    cy.getByData('unmapped-liabilities-table').should('not.exist');

    cy.contains('Liability Details').should('exist');
    cy.getByName(`liability.amountOwing`).should('have.value', '20,000');
    cy.getByName(`liability.amountFinanced`).should('have.value', '40,000');
    cy.getByName(`liability.paymentAmount`).should('have.value', '200');
  });

  it('shows the unmapped liability indicators on the index page', () => {
    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}/forms/assets-liabilities`, () => {
        return HttpResponse.json(assetsAndLiabilities.withUnmapped);
      }),
    ]);

    cy.getByData('page-loader').should('not.exist');

    cy.wait(500);

    cy.getByData('asset-liabilities-table').within(() => {
      cy.contains('span', 'Unmapped Liabilities').should('exist');
      cy.contains('td', 'Property').should('exist').click();
      cy.contains('td', 'Vehicles').should('exist').click();
      cy.contains('td', 'Unmapped Owner-Occupied Mortgage').should('exist');
      cy.contains('td', 'Unmapped Other Asset Loan').should('exist');
    });
  });
});
