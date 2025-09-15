import { application, loanDetails, roleTree, securities } from '@cy/fixtures';
import { EnablementEnumsPolicyProvider } from '@nodifi/types';
import { HttpResponse, http } from 'msw';

describe('Purchases details ', () => {
  beforeEach(() => {
    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}`, () => {
        return HttpResponse.json({
          ...application.get,
          status: 'Draft',
          stage: 'Active',
        });
      }),
      http.get(`http://localhost/applications/${application.get.guid}/forms/role-tree`, () => {
        return HttpResponse.json(roleTree.get);
      }),
    ]);

    cy.navigateTo(`/v2/applications/${application.get.guid}/purchases`);
  });

  it('shows purchases details page', () => {
    cy.contains('p', 'Assets').should('exist');
    cy.contains('p', 'Policies').should('exist');
    cy.contains('p', 'Loan').should('exist');

    cy.contains('h3', 'Assets').should('exist');
    cy.contains('p', 'Physical items being funded as part of this transaction.').should('exist');

    cy.contains('th', 'Description').should('exist');
    cy.contains('th', 'Purchase Price').should('exist');
    cy.contains('th', 'Loan Amount').should('exist');

    cy.contains('td', 'No assets found').should('exist');

    cy.contains('h3', 'Policies').should('exist');
    cy.contains(
      'p',
      'Add additional purchases for warranties and insurance premiums being sold as part of this transaction.'
    ).should('exist');

    cy.contains('th', 'Type').should('exist');
    cy.contains('th', 'Description').should('exist');
    cy.contains('th', 'Provider').should('exist');
    cy.contains('th', 'Financed').should('exist');
    cy.contains('th', 'Premium').should('exist');

    cy.contains('td', 'No policies found').should('exist');
  });

  it('hides policies for unsecured product types', () => {
    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}/enablement/loan-details`, () => {
        return HttpResponse.json({
          ...loanDetails.get,
          productType: 'personal-loan',
        });
      }),
    ]);

    cy.contains('p', 'Total Policies').should('not.exist');

    cy.contains('h3', 'Policies').should('not.exist');
    cy.contains(
      'p',
      'Add additional purchases for warranties and insurance premiums being sold as part of this transaction.'
    ).should('not.exist');

    cy.contains('th', 'Type').should('not.exist');
    cy.contains('th', 'Description').should('not.exist');
    cy.contains('th', 'Provider').should('not.exist');
    cy.contains('th', 'Financed').should('not.exist');
    cy.contains('th', 'Premium').should('not.exist');

    cy.contains('td', 'No policies found').should('not.exist');
  });

  it('can add purchase asset', () => {
    cy.contains('No assets found').should('exist');

    cy.clickButton('Asset');

    cy.contains('h2', 'Add Asset').should('exist');
    cy.contains('Motor Vehicle').click();

    cy.contains('h2', 'Asset Details').should('exist');
    cy.contains('h3', 'Motor Vehicle').should('exist');

    cy.contains('h3', 'Vendor Details').should('exist');
    cy.getByName('vendorDetails.vendorFound').within(() => [cy.contains('No').click()]);
    cy.getByName('vendorDetails.vendorType').within(() => {
      cy.contains('Dealer').click();
    });

    cy.contains('h3', 'Vendor Details').should('exist');
    cy.getByName('securityDetails.condition').within(() => [cy.contains('New').click()]);
    cy.contains('h6', 'Find Vehicle').should('exist');
    cy.getByName('securityDetails.yearOfManufacture').clear().type('2024');
    cy.getByName('securityDetails.make').clear().type('test');
    cy.getByName('securityDetails.model').clear().type('test');
    cy.getByName('securityDetails.variant').clear().type('test');

    cy.contains('h3', 'Purchase Price').should('exist');
    cy.getByName('purchasePrice.purchasePrice').clear().type('20000');
    cy.getByName('purchasePrice.cashDeposit').clear().type('1000');
    cy.getByName('purchasePrice.tradeInAmount').clear().type('1000');
    cy.getByName('purchasePrice.tradeInDescription').clear().type('test');
    cy.getByName('purchasePrice.payoutAmount').clear().type('1000');
    cy.getByName('purchasePrice.payoutTo').clear().type('test');

    cy.contains('h3', 'Additional Information').should('exist');
    cy.getByName('additionalInformation.nvic').clear().type('123');
    cy.getByName('additionalInformation.vin').clear().type('ZFAEFA261RX123456');
    cy.getByName('additionalInformation.engineNumber').clear().type('123');
    cy.getByName('additionalInformation.registrationNumber').clear().type('123');
    cy.autocomplete('additionalInformation.registrationState', ['Victoria']);
    cy.getByName('additionalInformation.buildDate').clear().type('022000');
    cy.getByName('additionalInformation.complianceDate').clear().type('022001');
    cy.getByName('additionalInformation.colour').clear().type('red');
    cy.autocomplete('additionalInformation.bodyType', ['Hatch']);
    cy.autocomplete('additionalInformation.transmission', ['Manual']);
    cy.getByName('additionalInformation.odometer').clear().type('red');
    cy.autocomplete('additionalInformation.fuelType', ['Petrol']);

    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}/enablement/securities`, () => {
        return HttpResponse.json(securities.get);
      }),
    ]);

    cy.clickButton('Save');

    cy.contains('Successfully added asset').should('exist');

    cy.contains('p', '$19,000.00').should('exist');
    cy.contains('p', '$23,233.00').should('exist');
    cy.contains('p', '$42,233.00').should('exist');

    cy.contains('td', '2024 test test test').should('exist');
    cy.contains('td', '$20,000.00').should('exist');
    cy.contains('td', '$19,000.00').should('exist');
  });

  it('can update purchase asset', () => {
    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}/enablement/securities`, () => {
        return HttpResponse.json(securities.get);
      }),
    ]);

    cy.contains('td', '2024 test test test').click();

    cy.contains('h2', 'Asset Details').should('exist');
    cy.contains('h3', 'Motor Vehicle').should('exist');

    cy.getByName('purchasePrice.purchasePrice').clear().type('30000');
    cy.getByName('purchasePrice.cashDeposit').clear().type('2000');
    cy.getByName('purchasePrice.tradeInAmount').clear().type('2000');
    cy.getByName('purchasePrice.tradeInDescription').clear().type('test update');
    cy.getByName('purchasePrice.payoutAmount').clear().type('2000');
    cy.getByName('purchasePrice.payoutTo').clear().type('test update');

    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}/enablement/securities`, () => {
        return HttpResponse.json({
          summary: {
            showPolicies: true,
            totalAssets: {
              value: '28000.00',
              currency: '$28,000.00',
            },
            totalAssetsFinanced: {
              value: '19000.00',
              currency: '$19,000.00',
            },
            totalPolicies: {
              value: '23233.00',
              currency: '$23,233.00',
            },
            totalPoliciesFinanced: {
              value: '23233.00',
              currency: '$23,233.00',
            },
            totalRequiredLoanAmount: {
              value: '51233.00',
              currency: '$51,233.00',
            },
          },
          assets: [
            {
              id: '288453699483746304',
              kind: {
                id: '9-2',
                name: 'Motor Vehicle',
              },
              parentKindId: '9-1',
              displayName: '2024 test test test',
              condition: 'Used',
              purchasePrice: {
                value: '30000.00',
                currency: '$30,000.00',
              },
              loanAmount: {
                value: '28000.00',
                currency: '$28,000.00',
              },
              cashDeposit: {
                value: '2000.00',
                currency: '$2,000.00',
              },
              tradeInAmount: {
                value: '2000.00',
                currency: '$2,000.00',
              },
              tradeInDescription: 'test update',
              payoutAmount: {
                value: '2000.00',
                currency: '$2,000.00',
              },
              payoutTo: 'test update',
              vendorKnown: false,
              vendorType: 'Private',
              vendorBusiness: '',
              vendorName: '',
              vendorContactName: '',
              vendorPhone: '',
              vendorEmail: '',
              vendorAddress: '',
              hin: '',
              hours: null,
              engineNumber: '123',
              registrationNumber: '123',
              registrationState: 'Victoria',
              buildDate: '2000-12-31',
              complianceDate: '2001-01-31',
              colour: 'red',
              bodyType: 'Hatch',
              transmission: 'Manual',
              odometer: 2000,
              fuelType: 'Petrol',
              nvic: '123',
              yearOfManufacture: 2024,
              vin: 'ZFAEFA261RX123456',
              make: 'test',
              model: 'test',
              variant: 'test',
              serialNumber: '',
            },
          ],
          policies: [],
        });
      }),
    ]);

    cy.clickButton('Save');
    cy.contains('Successfully updated asset').should('exist');

    cy.contains('p', '$28,000.00').should('exist');
    cy.contains('p', '$23,233.00').should('exist');
    cy.contains('p', '$51,233.00').should('exist');

    cy.contains('td', '2024 test test test').should('exist');
    cy.contains('td', '$30,000.00').should('exist');
    cy.contains('td', '$28,000.00').should('exist');
  });

  it('can update purchase asset and reset form for new entry', () => {
    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}/enablement/securities`, () => {
        return HttpResponse.json(securities.get);
      }),
    ]);

    cy.contains('td', '2024 test test test').click();

    cy.contains('h2', 'Asset Details').should('exist');
    cy.contains('h3', 'Motor Vehicle').should('exist');

    cy.getByName('purchasePrice.purchasePrice').clear().type('30000');
    cy.getByName('purchasePrice.cashDeposit').clear().type('2000');
    cy.getByName('purchasePrice.tradeInAmount').clear().type('2000');
    cy.getByName('purchasePrice.tradeInDescription').clear().type('test update');
    cy.getByName('purchasePrice.payoutAmount').clear().type('2000');
    cy.getByName('purchasePrice.payoutTo').clear().type('test update');

    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}/enablement/securities`, () => {
        return HttpResponse.json({
          summary: {
            showPolicies: true,
            totalAssets: {
              value: '28000.00',
              currency: '$28,000.00',
            },
            totalAssetsFinanced: {
              value: '19000.00',
              currency: '$19,000.00',
            },
            totalPolicies: {
              value: '23233.00',
              currency: '$23,233.00',
            },
            totalPoliciesFinanced: {
              value: '23233.00',
              currency: '$23,233.00',
            },
            totalRequiredLoanAmount: {
              value: '51233.00',
              currency: '$51,233.00',
            },
          },
          assets: [
            {
              id: '288453699483746304',
              kind: {
                id: '9-2',
                name: 'Motor Vehicle',
              },
              parentKindId: '9-1',
              displayName: '2024 test test test',
              condition: 'Used',
              purchasePrice: {
                value: '30000.00',
                currency: '$30,000.00',
              },
              loanAmount: {
                value: '28000.00',
                currency: '$28,000.00',
              },
              cashDeposit: {
                value: '2000.00',
                currency: '$2,000.00',
              },
              tradeInAmount: {
                value: '2000.00',
                currency: '$2,000.00',
              },
              tradeInDescription: 'test update',
              payoutAmount: {
                value: '2000.00',
                currency: '$2,000.00',
              },
              payoutTo: 'test update',
              vendorKnown: false,
              vendorType: 'Private',
              vendorBusiness: '',
              vendorName: '',
              vendorContactName: '',
              vendorPhone: '',
              vendorEmail: '',
              vendorAddress: '',
              hin: '',
              hours: null,
              engineNumber: '123',
              registrationNumber: '123',
              registrationState: 'Victoria',
              buildDate: '2000-12-31',
              complianceDate: '2001-01-31',
              colour: 'red',
              bodyType: 'Hatch',
              transmission: 'Manual',
              odometer: 2000,
              fuelType: 'Petrol',
              nvic: '123',
              yearOfManufacture: 2024,
              vin: 'ZFAEFA261RX123456',
              make: 'test',
              model: 'test',
              variant: 'test',
              serialNumber: '',
            },
          ],
          policies: [],
        });
      }),
    ]);

    cy.clickButton('Save & New');
    cy.contains('Successfully updated asset').should('exist');

    cy.contains('h2', 'Add Asset').should('exist');
  });

  it('can delete purchase asset', () => {
    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}/enablement/securities`, () => {
        return HttpResponse.json(securities.get);
      }),
    ]);

    cy.contains('td', '2024 test test test').click();

    cy.clickButton('Delete');

    cy.contains('h6', 'Delete Asset').should('exist');
    cy.contains('p', 'Are you sure you want to delete this asset from the application?').should('exist');
    cy.contains('h6', 'Delete Asset').should('exist');

    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}/enablement/securities`, () => {
        return HttpResponse.json(securities.empty);
      }),
    ]);

    cy.clickByData('primary-action');
    cy.contains('Successfully asset deleted');
    cy.contains('td', '2024 test test test').should('not.exist');
  });

  it('can add purchase policy', () => {
    cy.contains('No policies found').should('exist');

    cy.clickButton('Policy');

    cy.contains('h2', 'Add Policy').should('exist');
    cy.contains('Insurance').click();

    cy.contains('h3', 'Insurance').should('exist');
    cy.getByName('premium').clear().type('23233');
    cy.autocomplete('provider', [EnablementEnumsPolicyProvider.AAIAAMI]);
    cy.getByName('isFinanced').within(() => {
      cy.contains('Yes').click();
    });
    cy.getByName('description')
      .clear()
      .type(
        'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Cras pellentesque risus ac molestie porta. Mauris commodo libero efficitur hendrerit varius. Proin rhoncus risus non congue tempus. '
      );

    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}/enablement/securities`, () => {
        return HttpResponse.json(securities.get);
      }),
    ]);

    cy.clickButton('Save');

    cy.contains('Successfully policy added').should('exist');

    cy.contains('p', '$19,000.00').should('exist');
    cy.contains('p', '$23,233.00').should('exist');
    cy.contains('p', '$42,233.00').should('exist');

    cy.contains('td', 'Insurance').should('exist');
    cy.contains('td', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Cras pellentesque').should('exist');
    cy.contains('td', 'AAI - AAMI').should('exist');
    cy.contains('td', 'Yes').should('exist');
    cy.contains('td', '$23,233.00').should('exist');
  });

  it('can update purchase policy', () => {
    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}/enablement/securities`, () => {
        return HttpResponse.json(securities.get);
      }),
    ]);

    cy.contains('td', 'Insurance').click();

    cy.contains('h2', 'Policy Details').should('exist');
    cy.contains('h3', 'Insurance').should('exist');

    cy.contains('h3', 'Insurance').should('exist');
    cy.getByName('premium').clear().type('20000');
    cy.autocomplete('provider', [EnablementEnumsPolicyProvider.AAIApia]);
    cy.getByName('isFinanced').within(() => {
      cy.contains('No').click();
    });
    cy.getByName('description').clear().type('test ');

    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}/enablement/securities`, () => {
        return HttpResponse.json({
          summary: {
            showPolicies: true,
            totalAssets: {
              value: '20000.00',
              currency: '$20,000.00',
            },
            totalAssetsFinanced: {
              value: '19000.00',
              currency: '$19,000.00',
            },
            totalPolicies: {
              value: '20000.00',
              currency: '$20,000.00',
            },
            totalPoliciesFinanced: {
              value: '0.00',
              currency: '$0.00',
            },
            totalRequiredLoanAmount: {
              value: '39000.00',
              currency: '$39,000.00',
            },
          },
          assets: [],
          policies: [
            {
              id: '292909898261016576',
              type: {
                id: '9-46',
                name: 'Insurance',
              },
              description: 'test',
              provider: 'AAI - Apia',
              isFinanced: false,
              premium: {
                value: '20000.00',
                currency: '$20,000.00',
              },
            },
          ],
        });
      }),
    ]);

    cy.clickButton('Save');
    cy.contains('Successfully policy updated').should('exist');

    cy.contains('p', '$19,000.00').should('exist');
    cy.contains('p', '$20,000.00').should('exist');
    cy.contains('p', '$39,000.00').should('exist');

    cy.contains('td', 'Insurance').should('exist');
    cy.contains('td', 'test').should('exist');
    cy.contains('td', 'AAI - Apia').should('exist');
    cy.contains('td', 'No').should('exist');
    cy.contains('td', '$20,000.00').should('exist');
  });

  it('can update purchase policy and reset form for new entry', () => {
    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}/enablement/securities`, () => {
        return HttpResponse.json(securities.get);
      }),
    ]);

    cy.contains('td', 'Insurance').click();

    cy.contains('h2', 'Policy Details').should('exist');
    cy.contains('h3', 'Insurance').should('exist');

    cy.contains('h3', 'Insurance').should('exist');
    cy.getByName('premium').clear().type('20000');
    cy.autocomplete('provider', [EnablementEnumsPolicyProvider.AAIApia]);
    cy.getByName('isFinanced').within(() => {
      cy.contains('No').click();
    });
    cy.getByName('description').clear().type('test ');

    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}/enablement/securities`, () => {
        return HttpResponse.json({
          totalAssets: {
            value: '19000.00',
            currency: '$19,000.00',
          },
          totalPolicies: {
            value: '20000.00',
            currency: '$20,000.00',
          },
          totalRequiredLoanAmount: {
            value: '39000.00',
            currency: '$39,000.00',
          },
          assets: [],
          policies: [
            {
              id: '292909898261016576',
              type: {
                id: '9-46',
                name: 'Insurance',
              },
              description: 'test',
              provider: 'AAI - Apia',
              isFinanced: false,
              premium: {
                value: '20000.00',
                currency: '$20,000.00',
              },
            },
          ],
        });
      }),
    ]);

    cy.clickButton('Save & New');
    cy.contains('Successfully policy updated').should('exist');

    cy.contains('h2', 'Add Policy').should('exist');
    cy.contains('Insurance').should('exist');
    cy.contains('Warranty').should('exist');
  });

  it('can delete purchase policy', () => {
    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}/enablement/securities`, () => {
        return HttpResponse.json(securities.get);
      }),
    ]);

    cy.contains('td', 'Insurance').click();

    cy.contains('h2', 'Policy Details').should('exist');
    cy.contains('h3', 'Insurance').should('exist');

    cy.clickButton('Delete');

    cy.contains('h6', 'Delete Policy').should('exist');
    cy.contains('p', 'Are you sure you want to delete this policy from the application?').should('exist');
    cy.contains('h6', 'Delete Policy').should('exist');

    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}/enablement/securities`, () => {
        return HttpResponse.json(securities.empty);
      }),
    ]);

    cy.clickByData('primary-action');
    cy.contains('Successfully policy deleted');
    cy.contains('td', 'Insurance').should('not.exist');
  });

  it('can add purchase policy with custom provider', () => {
    cy.contains('No policies found').should('exist');

    cy.clickButton('Policy');

    cy.contains('h2', 'Add Policy').should('exist');
    cy.contains('Insurance').click();

    cy.contains('h3', 'Insurance').should('exist');
    cy.getByName('premium').clear().type('23233');
    cy.getByName('provider').type('Custom Provider');
    cy.getByName('isFinanced').within(() => {
      cy.contains('Yes').click();
    });
    cy.getByName('description')
      .clear()
      .type(
        'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Cras pellentesque risus ac molestie porta. Mauris commodo libero efficitur hendrerit varius. Proin rhoncus risus non congue tempus. '
      );

    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}/enablement/securities`, () => {
        return HttpResponse.json({
          ...securities.get,
          policies: securities.get.policies.map((policy) => {
            return {
              ...policy,
              provider: 'Custom Provider',
            };
          }),
        });
      }),
    ]);

    cy.clickButton('Save');

    cy.contains('Successfully policy added').should('exist');

    cy.contains('p', '$19,000.00').should('exist');
    cy.contains('p', '$20,000.00').should('exist');
    cy.contains('p', '$23,233.00').should('exist');
    cy.contains('p', '$42,233.00').should('exist');

    cy.contains('td', 'Insurance').should('exist');
    cy.contains('td', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Cras pellentesque').should('exist');
    cy.contains('td', 'Custom Provider').should('exist');
    cy.contains('td', 'Yes').should('exist');
    cy.contains('td', '$23,233.00').should('exist');
  });
});
