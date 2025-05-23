import { addresses, application, person } from '@cy/fixtures';
import { NodifiEnumValuesResidentialSituation, NodifiEnumValuesState } from '@nodifi/types';
import { HttpResponse, http } from 'msw';
import { PeopleFrequencyOptions, stateOptions } from '../../../../../constants';

describe('People Step', () => {
  beforeEach(() => cy.navigateTo(`/v2/applications/${application.get.guid}/individual/people`));

  it('can add a person', () => {
    cy.getByName('personalDetails.firstName').clear().type('Michael');
    cy.getByName('personalDetails.middleName').clear().type('Frontend Enthusiast');
    cy.getByName('personalDetails.lastName').clear().type('Dyrynda');
    cy.getByName('personalDetails.dateOfBirth').clear().type('01021982');
    cy.getByName('personalDetails.phone').clear().type('0416760486');
    cy.getByName('personalDetails.otherPhone').clear().type('0411111111');
    cy.getByName('personalDetails.email').clear().type('michael.dyrynda@lmg.broker');

    cy.radioByName('personalDetails.gender', ['Male']);
    cy.radioByName('personalDetails.maritalStatus', ['Married']);

    cy.getByName('dependants.numberOfDependants').clear().type('2');
    cy.getByData('ageOfDependants').children().should('have.length', 2);

    cy.getByName('dependants.ageOfDependants.0.age').clear().type('10');
    cy.getByName('dependants.ageOfDependants.1.age').clear().type('7');

    cy.autocomplete('citizenshipInformation.primaryCountryOfCitizenship', ['Zimbabwe']);
    cy.autocomplete('citizenshipInformation.secondaryCountryOfCitizenship', ['Somalia']);
    cy.autocomplete('citizenshipInformation.visa', ['988']);

    cy.getByName('citizenshipInformation.visaExpiryDate').clear().type('01022026');

    cy.getByData('idInformationOptions').within(() => {
      cy.getByName('idInformation.driversLicence.hasDriversLicenseInformation').click();
    });

    cy.getByData('drivers-licence-information-section').should('be.visible');

    cy.getByData('drivers-licence-information-section').within(() => {
      cy.getByName('idInformation.driversLicence.licenceNumber').clear().type('000000000');
      cy.getByName('idInformation.driversLicence.expiryDate').clear().type('01012026');
      cy.getByName('idInformation.driversLicence.cardNumber').clear().type('0000000000000000');
    });

    cy.contains('Credit Information').should('exist');
    cy.getByName('creditInformation.comprehensiveCreditScore').clear().type('700');
    cy.getByName('creditInformation.oneScore').clear().type('720');
    cy.getByName('creditInformation.negativeDataScore').clear().type('690');
    cy.getByName('creditInformation.oneToOneScore').clear().type('710');

    cy.radioByName('creditInformation.creditDefaults', ['Paid']);
    cy.radioByName('creditInformation.bankruptcyClaimed', ['Current']);

    cy.getByName('creditInformation.bankruptcyPart9').should('exist');
    cy.radioByName('creditInformation.bankruptcyPart9', ['Yes']);

    cy.getByName('creditInformation.bankruptcyDeclaredDate').clear().type('01012024');

    cy.radioByName('creditInformation.bankruptcyClaimed', ['Discharged']);

    cy.getByName('creditInformation.bankruptcyDischargedDate').clear().type('01012026');

    cy.getByData('address-history-table').should('exist');
    cy.getByData('address-history-table').within(() => {
      cy.get('tbody').should('exist');
      cy.get('tbody').children().should('have.length', 1);
      cy.contains('No address history found.').should('exist');
    });

    cy.clickButton('Address');

    cy.contains('Add Address').should('be.visible');

    cy.getByName('type')
      .click()
      .then(() => {
        cy.get('#type-listbox').within(() => {
          cy.contains('li', 'Current').click();
        });
      });

    cy.clickButton('Show Manual Address');

    cy.getByData('manual-address-form').should('exist');
    cy.getByName('address.streetNumber').clear().type('1');
    cy.getByName('address.streetName').clear().type('Main');
    cy.getByName('address.streetType').clear().type('Street');
    cy.getByName('address.suburb').clear().type('Adelaide');
    cy.getByName('address.postcode').clear().type('5000');

    cy.autocomplete('address.state', Object.values(stateOptions));
    cy.autocomplete('situation', Object.values(NodifiEnumValuesResidentialSituation));

    cy.getByName('startDate').clear().type('01012020');
    cy.getByName('endDate').should('not.exist');
    cy.getByName('expenseDetails.paymentAmount').should('be.visible');
    cy.getByName('expenseDetails.paymentAmount').clear().type('1000.00');

    cy.autocomplete('expenseDetails.paymentFrequency', PeopleFrequencyOptions);

    cy.worker([
      http.get(
        `http://localhost/applications/${application.get.guid}/forms/people/${person.initial.id}/addresses`,
        () => {
          return HttpResponse.json(addresses.patch);
        }
      ),
    ]);

    cy.getByData('base-drawer-actions').within(() => {
      cy.clickButton('Save');
    });
  });

  it('can show drivers licence form and be filled out', () => {
    cy.getByData('idInformationOptions').within(() => {
      cy.getByName('idInformation.driversLicence.hasDriversLicenseInformation').click();
    });

    cy.getByData('drivers-licence-information-section').should('be.visible');

    cy.getByData('drivers-licence-information-section').within(() => {
      cy.getByName('idInformation.driversLicence.licenceNumber').clear().type('000000000');
      cy.getByName('idInformation.driversLicence.expiryDate').clear().type('01012026');
      cy.getByName('idInformation.driversLicence.cardNumber').clear().type('0000000000000000');
    });

    cy.autocomplete('idInformation.driversLicence.state', Object.values(NodifiEnumValuesState));
  });

  it('can show medicare form and be filled out', () => {
    cy.getByData('idInformationOptions').within(() => {
      cy.getByName('idInformation.medicare.hasMedicareInformation').click();
    });

    cy.getByData('medicare-information-section').should('be.visible');

    cy.getByData('medicare-information-section').within(() => {
      cy.getByName('idInformation.medicare.number').clear().type('0000000000');
      cy.getByName('idInformation.medicare.cardPosition').clear().type('1');
      cy.getByName('idInformation.medicare.expiryDate').clear().type('0226');

      cy.radioByName('idInformation.medicare.cardType', ['Green', 'Blue', 'Yellow']);
    });
  });

  it('can show passport form and be filled out', () => {
    cy.getByData('idInformationOptions').within(() => {
      cy.getByName('idInformation.passport.hasPassportInformation').click();
    });

    cy.getByData('passport-information-section').within(() => {
      cy.getByName('idInformation.passport.number').clear().type('000000000');
      cy.getByName('idInformation.passport.issueDate').clear().type('01012022');
      cy.getByName('idInformation.passport.expiryDate').clear().type('01012026');
    });

    cy.autocomplete('idInformation.passport.countryOfIssue', ['Australia']);
  });

  it('can show proof of age form and be filled out', () => {
    cy.getByData('idInformationOptions').within(() => {
      cy.getByName('idInformation.proofOfAge.hasProofOfAgeInformation').click();
    });

    cy.getByData('proof-of-age-information-section').within(() => {
      cy.getByName('idInformation.proofOfAge.number').clear().type('000000000');
    });

    cy.autocomplete('idInformation.proofOfAge.state', Object.values(NodifiEnumValuesState));
  });

  it('will show bankruptcy fields if bankruptcy claimed is current or discharged', () => {
    cy.getByData('page-loader').should('not.exist');

    cy.wait(1000);

    cy.contains('Credit Information').should('exist');

    cy.radioByName('creditInformation.bankruptcyClaimed', ['Current']);
    cy.getByName('creditInformation.bankruptcyPart9').should('exist');
    cy.getByName('creditInformation.bankruptcyDeclaredDate').should('exist');
    cy.getByName('creditInformation.bankrunptcyDischargedDate').should('not.exist');

    cy.radioByName('creditInformation.bankruptcyClaimed', ['Discharged']);
    cy.getByName('creditInformation.bankruptcyPart9').should('exist');
    cy.getByName('creditInformation.bankruptcyDeclaredDate').should('exist');
    cy.getByName('creditInformation.bankruptcyDischargedDate').should('exist');
  });

  it('will allow for age of 0 for dependants', () => {
    cy.getByName('personalDetails.firstName').clear().type('Steve');
    cy.getByName('personalDetails.lastName').clear().type('Buscemi');
    cy.getByName('personalDetails.dateOfBirth').clear().type('01021982');
    cy.getByName('personalDetails.phone').clear().type('0416760486');
    cy.getByName('personalDetails.otherPhone').clear().type('0411111111');
    cy.getByName('personalDetails.email').clear().type('steve.buscemi@lmg.broker');

    cy.radioByName('personalDetails.gender', ['Male']);
    cy.radioByName('personalDetails.maritalStatus', ['Married']);

    cy.getByName('dependants.numberOfDependants').clear().type('2');
    cy.getByData('ageOfDependants').children().should('have.length', 2);

    cy.getByName('dependants.ageOfDependants.0.age').clear().type('0');
    cy.getByName('dependants.ageOfDependants.1.age').clear().type('7');

    cy.clickByData('primaryAction');

    cy.contains('Saved people details').should('exist');

    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}/forms/people/${person.initial.id}`, () => {
        return HttpResponse.json({
          ...person.initial,
          dependants: {
            numberOfDependants: '2',
            ageOfDependants: ['0', '7'],
          },
        });
      }),
    ]);

    cy.navigateTo(`/v2/applications/${application.get.guid}/individual/people`);

    cy.getByName('dependants.ageOfDependants.0.age').should('have.value', '0');
    cy.getByName('dependants.ageOfDependants.1.age').should('have.value', '7');
  });

  it('renders id information if they are partially filled out', () => {
    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}/forms/people/${person.initial.id}`, () => {
        return HttpResponse.json({
          ...person.initial,
          idInformation: {
            ...person.initial.idInformation,
            medicare: {
              number: '123456',
              expiryDate: null,
              cardPosition: '',
              cardType: null,
              hasMedicareInformation: true,
            },
          },
        });
      }),
    ]);

    cy.navigateTo(`/v2/applications/${application.get.guid}/individual/people`);

    cy.getByData('drivers-licence-information-section').should('not.exist');
    cy.getByData('medicare-information-section').within(() => {
      cy.getByName('idInformation.medicare.number').should('exist');
    });
    cy.getByData('passport-information-section').should('not.exist');
    cy.getByData('proof-of-age-information-section').should('not.exist');
  });
});
