import { addresses, application, expenses, incomes, person, preferencesAndPriorities, references } from '@cy/fixtures';
import { NodifiEnumValuesResidentialSituation, NodifiEnumValuesState } from '@nodifi/types';
import { format, sub } from 'date-fns';
import { HttpResponse, http } from 'msw';
import { incomeTypes } from '../../../../../components/Blocks/Income/IncomeTypeSelector.component';
import {
  AssetsAndLiabilitiesTypes,
  CustomerPriorityOptions,
  EmploymentJobStatusOptions,
  PeopleFrequencyOptions,
  frequencyOptions,
  referenceTypes,
  settlementOptions,
  stateOptions,
  termOptions,
} from '../../../../../constants';

describe('Individual application', () => {
  it('can complete the preferences and priorities step', () => {
    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}/forms/preferences-and-priorities`, () => {
        return HttpResponse.json(preferencesAndPriorities.initial);
      }),
    ]);
    // STEP: PREFERENCES AND PRIORITIES STEP
    cy.navigateTo(`/v2/applications/${application.get.guid}/individual/preferences-and-priorities`);

    cy.getByData('page-loader').should('not.exist');

    cy.contains('Preferences and Priorities').should('exist');

    cy.getByName('initialPreferences.preferredLoanAmount').clear().type('50,000.00');
    cy.getByName('initialPreferences.preferredLoanAmount').should('have.value', '50,000.00');

    cy.getByName('initialPreferences.preferredLoanAmount').clear().type('100,000.00');
    cy.getByName('initialPreferences.preferredLoanAmount').should('have.value', '100,000.00');

    cy.getByName('initialPreferences.preferredBalloon').clear().type('10,000.00');
    cy.getByName('initialPreferences.preferredBalloon').should('have.value', '10,000.00');

    cy.getByName('initialPreferences.preferredBalloon').clear().type('40,000.00');
    cy.getByName('initialPreferences.preferredBalloon').should('have.value', '40,000.00');

    cy.autocomplete('initialPreferences.preferredTerm', termOptions);

    cy.getByName('initialPreferences.preferredTerm').should('have.value', termOptions.at(-1)?.label);

    cy.autocomplete('initialPreferences.preferredSettlement', settlementOptions);

    cy.getByName('initialPreferences.preferredSettlement').should('have.value', settlementOptions.at(-1)?.label);

    cy.getByName('initialPreferences.preferredPayment').clear().type('750.00');
    cy.getByName('initialPreferences.preferredPayment').should('have.value', '750.00');

    cy.autocomplete('initialPreferences.preferredFrequency', frequencyOptions);

    cy.getByName('initialPreferences.preferredFrequency').should('have.value', frequencyOptions.at(-1)?.label);

    cy.radioByName('initialPreferences.additionalPayments', ['No', 'Yes']);

    cy.getByName('initialPreferences.preferredLender').clear().type('Plenti');
    cy.getByName('initialPreferences.preferredLender').should('have.value', 'Plenti');

    cy.getByName('initialPreferences.lenderReason').clear().type('I like Plenti');
    cy.getByName('initialPreferences.lenderReason').should('have.value', 'I like Plenti');

    cy.clickByData('primaryAction');
    cy.clickByData('tertiaryAction');

    cy.getByName('initialPreferences.preferredLoanAmount').should('have.value', '100,000.00');
    cy.getByName('initialPreferences.preferredBalloon').should('have.value', '40,000.00');
    cy.getByName('initialPreferences.preferredTerm').should('have.value', termOptions.at(-1)?.label);
    cy.getByName('initialPreferences.preferredSettlement').should('have.value', settlementOptions.at(-1)?.label);
    cy.getByName('initialPreferences.preferredPayment').should('have.value', '750.00');
    cy.getByName('initialPreferences.preferredFrequency').should('have.value', frequencyOptions.at(-1)?.label);

    cy.radioByName('initialPreferences.additionalPayments', ['No', 'Yes']);

    cy.getByName('initialPreferences.preferredLender').should('have.value', 'Plenti');
    cy.getByName('initialPreferences.lenderReason').should('have.value', 'I like Plenti');

    cy.clickByData('primaryAction');

    cy.getByData('root').within(() => {
      for (const priority of CustomerPriorityOptions) {
        cy.clickByData(`root-${priority.id}`);
      }
    });

    cy.getByData('container').within(() => {
      for (const priority of CustomerPriorityOptions) {
        cy.getByData(`container-${priority.id}`).should('exist');
      }
    });

    cy.getByData('container').within(() => {
      for (const priority of CustomerPriorityOptions) {
        cy.clickByData(`container-${priority.id}`);
      }
    });

    cy.getByData('root').within(() => {
      for (const priority of CustomerPriorityOptions) {
        cy.getByData(`root-${priority.id}`).should('exist');
      }
    });

    cy.getByData('root').within(() => {
      for (const priority of CustomerPriorityOptions) {
        cy.clickByData(`root-${priority.id}`);
      }
    });

    cy.getByData('container').within(() => {
      for (const priority of CustomerPriorityOptions) {
        cy.getByData(`container-${priority.id}`).should('exist');
      }
    });

    cy.getByName('customerPriorities.otherCustomerPriorities').clear().type('I like Plenti');
  });

  it('can complete the people step', () => {
    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}/forms/preferences-and-priorities`, () => {
        return HttpResponse.json(preferencesAndPriorities.initial);
      }),
    ]);

    cy.navigateTo(`/v2/applications/${application.get.guid}/individual/people`);

    cy.getByName('personalDetails.firstName').clear().type('Michael');
    cy.getByName('personalDetails.middleName').clear().type('Frontend Enthusiast');
    cy.getByName('personalDetails.lastName').clear().type('Dyrynda');
    cy.getByName('personalDetails.dateOfBirth').clear().type('01021982');
    cy.getByName('personalDetails.phone').clear().type('0416760486');
    cy.getByName('personalDetails.otherPhone').clear().type('0411111111');
    cy.getByName('personalDetails.email').clear().type('michael.dyrynda@lmg.broker');

    cy.radioByName('personalDetails.gender', ['Male', 'Female', 'Other']);
    cy.radioByName('personalDetails.maritalStatus', ['Single', 'DeFacto', 'Married']);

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
      cy.getByName('idInformation.medicare.hasMedicareInformation').click();
      cy.getByName('idInformation.passport.hasPassportInformation').click();
      cy.getByName('idInformation.proofOfAge.hasProofOfAgeInformation').click();
    });

    cy.getByData('drivers-licence-information-section').should('be.visible');
    cy.getByData('medicare-information-section').should('be.visible');
    cy.getByData('passport-information-section').should('be.visible');
    cy.getByData('proof-of-age-information-section').should('be.visible');

    cy.getByData('drivers-licence-information-section').within(() => {
      cy.getByName('idInformation.driversLicence.licenceNumber').clear().type('000000000');
      cy.getByName('idInformation.driversLicence.expiryDate').clear().type('01012026');
      cy.getByName('idInformation.driversLicence.cardNumber').clear().type('0000000000000000');
    });

    cy.autocomplete('idInformation.driversLicence.state', Object.values(NodifiEnumValuesState));

    cy.getByData('medicare-information-section').within(() => {
      cy.getByName('idInformation.medicare.number').clear().type('0000000000');
      cy.getByName('idInformation.medicare.cardPosition').clear().type('1');
      cy.getByName('idInformation.medicare.expiryDate').clear().type('01012026');

      cy.radioByName('idInformation.medicare.cardType', ['Green', 'Blue', 'Yellow']);
    });

    cy.getByData('passport-information-section').within(() => {
      cy.getByName('idInformation.passport.number').clear().type('000000000');
      cy.getByName('idInformation.passport.issueDate').clear().type('01012022');
      cy.getByName('idInformation.passport.expiryDate').clear().type('01012026');
    });

    cy.autocomplete('idInformation.passport.countryOfIssue', ['Australia']);

    cy.getByData('proof-of-age-information-section').within(() => {
      cy.getByName('idInformation.proofOfAge.number').clear().type('000000000');
    });

    cy.autocomplete('idInformation.proofOfAge.state', Object.values(NodifiEnumValuesState));

    cy.contains('Credit Information').should('exist');
    cy.getByName('creditInformation.comprehensiveCreditScore').clear().type('700');
    cy.getByName('creditInformation.oneScore').clear().type('720');
    cy.getByName('creditInformation.negativeDataScore').clear().type('690');
    cy.getByName('creditInformation.oneToOneScore').clear().type('710');

    cy.radioByName('creditInformation.creditDefaults', ['None', 'Paid', 'Unpaid']);
    cy.radioByName('creditInformation.bankruptcyClaimed', ['None', 'Current', 'Discharged', 'Current']);

    cy.getByName('creditInformation.bankruptcyPart9').should('exist');
    cy.radioByName('creditInformation.bankruptcyPart9', ['No', 'Yes']);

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

    cy.worker([
      http.get(
        `http://localhost/applications/${application.get.guid}/forms/people/${person.initial.id}/addresses`,
        () => {
          return HttpResponse.json(addresses.patch);
        }
      ),
    ]);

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

    cy.getByData('base-drawer-actions').within(() => {
      cy.clickButton('Save');
    });

    cy.getByData('address-history-table').within(() => {
      cy.get('tbody').should('exist');
      cy.get('tbody').children().should('have.length', 1);
      cy.contains('Current').should('exist');
      cy.contains('1 Main Street, Adelaide, Western Australia, 5000').should('exist');
    });
  });

  it('can complete the income step', () => {
    // STEP: INCOME STEP
    cy.worker([
      http.get(
        `http://localhost/applications/${application.get.guid}/forms/incomes/people/${person.initial.id}`,
        () => {
          return HttpResponse.json({
            ...incomes.initial,
            currentIncomes: [],
          });
        }
      ),
    ]);

    cy.navigateTo(`/v2/applications/${application.get.guid}/individual/income`);

    cy.getByData('page-loader').should('not.exist');

    cy.contains('Income').should('exist');

    cy.contains('Total Employment').should('exist');
    cy.contains('0 months').should('exist');

    cy.contains('Total Monthly Income').should('exist');
    cy.contains('$0.00').should('exist');

    cy.contains('Current Income').should('exist');

    cy.clickButton('Income');

    for (const incomeType of incomeTypes) {
      cy.contains(incomeType.label).should('exist');
      cy.contains(incomeType.label).click();

      if (incomeType.children) {
        for (const child of incomeType.children) {
          cy.getByData(`${incomeType.label}-type-selector-collapse`).within(() => {
            cy.contains(child.label).should('exist');
            cy.contains(child.label).click();
          });

          cy.contains(`Add ${child.label} Income`).should('exist');
          cy.clickButton('Back');
          cy.contains(incomeType.label).click();
        }
      } else {
        cy.contains(`Add ${incomeType.label} Income`).should('exist');
        cy.clickButton('Back');
      }
    }

    cy.contains('PAYG Employment').click();

    cy.getByName('individualIncome.startDate')
      .clear()
      .type(format(sub(new Date(), { months: 5 }), 'dd/MM/yyyy'));

    cy.getByName('individualIncome.onProbation').should('exist');

    cy.clickByData('primaryAction');
    cy.contains('On probation is required').should('exist');

    cy.radioByName('individualIncome.onProbation', ['No']);
    cy.contains('On probation is required').should('not.exist');

    cy.radioByName('individualIncome.onProbation', ['Yes']);
    cy.contains('On probation is required').should('not.exist');

    cy.getByName('individualIncome.startDate')
      .clear()
      .type(format(sub(new Date(), { years: 2 }), 'dd/MM/yyyy'));
    cy.getByName('individualIncome.onProbation').should('not.exist');

    cy.autocomplete('individualIncome.employmentStatus', EmploymentJobStatusOptions);
    cy.getByName('individualIncome.employmentStatus').should('have.value', EmploymentJobStatusOptions.at(-1)?.label);

    cy.getByName('individualIncome.jobTitle').clear().type('Pumpkin Farmer');
    cy.getByName('individualIncome.jobTitle').should('have.value', 'Pumpkin Farmer');

    cy.getByName('individualIncomeEmployerDetails.employerName').clear().type('Pumpkin Farm');
    cy.getByName('individualIncomeEmployerDetails.employerName').should('have.value', 'Pumpkin Farm');

    cy.getByName('individualIncomeEmployerDetails.abn').clear().type('12345678901');
    cy.getByName('individualIncomeEmployerDetails.abn').should('have.value', '12 345 678 901');

    cy.clickButton('Show Manual Address');

    cy.getByData('manual-address-form').should('exist');

    cy.getByName('individualIncomeEmployerDetails.address.streetNumber').clear().type('1');
    cy.getByName('individualIncomeEmployerDetails.address.streetNumber').should('have.value', '1');
    cy.getByName('individualIncomeEmployerDetails.address.streetName').clear().type('Pumpkin');
    cy.getByName('individualIncomeEmployerDetails.address.streetName').should('have.value', 'Pumpkin');
    cy.getByName('individualIncomeEmployerDetails.address.streetType').clear().type('Farm');
    cy.getByName('individualIncomeEmployerDetails.address.streetType').should('have.value', 'Farm');
    cy.getByName('individualIncomeEmployerDetails.address.suburb').clear().type('Pumpkinville');
    cy.getByName('individualIncomeEmployerDetails.address.suburb').should('have.value', 'Pumpkinville');
    cy.getByName('individualIncomeEmployerDetails.address.postcode').clear().type('1234');
    cy.getByName('individualIncomeEmployerDetails.address.postcode').should('have.value', '1234');

    cy.autocomplete('individualIncomeEmployerDetails.address.state', Object.values(stateOptions));
    cy.getByName('individualIncomeEmployerDetails.address.state').should('have.value', stateOptions.at(-1)?.label);

    cy.getByName('individualIncomeEmployerDetails.contactPerson.name').clear().type('Pumpkin Pete');
    cy.getByName('individualIncomeEmployerDetails.contactPerson.name').should('have.value', 'Pumpkin Pete');

    cy.getByName('individualIncomeEmployerDetails.contactPerson.landline').clear().type('1234567890');
    cy.getByName('individualIncomeEmployerDetails.contactPerson.landline').should('have.value', '12 3456 7890');

    cy.getByName('individualIncomeEmployerDetails.contactPerson.directMobile').clear().type('0987654321');
    cy.getByName('individualIncomeEmployerDetails.contactPerson.directMobile').should('have.value', '09 8765 4321');

    cy.getByName('individualIncomeBaseSalary.netStandardPay').clear().type('100000');
    cy.getByName('individualIncomeBaseSalary.netStandardPay').should('have.value', '100,000');

    cy.autocomplete('individualIncomeBaseSalary.incomePeriod', PeopleFrequencyOptions);
    cy.getByName('individualIncomeBaseSalary.incomePeriod').should('have.value', PeopleFrequencyOptions.at(-1)?.label);

    cy.getByName('individualIncomeBaseSalary.grossAnnualIncome').clear().type('120000');
    cy.getByName('individualIncomeBaseSalary.grossAnnualIncome').should('have.value', '120,000');

    cy.getByName('individualIncomeAdditionalPackage.overtimePay').clear().type('100');
    cy.getByName('individualIncomeAdditionalPackage.overtimePay').should('have.value', '100');

    cy.getByName('individualIncomeAdditionalPackage.bonus').clear().type('100');
    cy.getByName('individualIncomeAdditionalPackage.bonus').should('have.value', '100');

    cy.getByName('individualIncomeAdditionalPackage.commission').clear().type('100');
    cy.getByName('individualIncomeAdditionalPackage.commission').should('have.value', '100');

    cy.getByName('individualIncomeAdditionalPackage.workAllowance').clear().type('100');
    cy.getByName('individualIncomeAdditionalPackage.workAllowance').should('have.value', '100');

    cy.worker([
      http.get(
        `http://localhost/applications/${application.get.guid}/forms/incomes/people/${person.initial.id}`,
        () => {
          return HttpResponse.json(incomes.get);
        }
      ),
    ]);

    cy.clickByData('primaryAction');

    cy.contains('h2', 'Income').should('exist');

    cy.contains('p', '2 years, 5 months').should('exist');
    cy.contains('p', '$100,400.00').should('exist');

    cy.getByData('current-income-table').within(() => {
      cy.get('tbody').children().should('have.length', 2);

      cy.contains('td', 'PAYG Employment').should('exist');
      cy.contains('td', 'Contract').should('exist');
      cy.contains('td', 'Pumpkin Farmer').should('exist');
      cy.contains('td', '22/06/2022').should('exist');
      cy.contains('td', '2 years, 5 months').should('exist');
      cy.contains('td', '$100,400.00').should('exist');

      cy.clickByData('expand-row');

      cy.contains('p', 'Income Situation').should('exist');
      cy.contains('p', 'Current').should('exist');
      cy.contains('p', 'Start Date').parent().contains('p', '22/06/2022').should('exist');
      cy.contains('p', 'Employment Status').parent().contains('p', 'Contract').should('exist');
      cy.contains('p', 'Job Title').parent().contains('p', 'Pumpkin Farmer').should('exist');
      cy.contains('p', 'Employer Name').parent().contains('p', 'Pumpkin Farm').should('exist');
      cy.contains('p', 'ABN').parent().contains('p', '12 345 678 901').should('exist');
      cy.contains('p', 'Address')
        .parent()
        .contains('p', '1 Pumpkin Farm, Pumpkinville, Western Australia, 1234')
        .should('exist');
      cy.contains('h6', 'Base Salary / Wage Details').should('exist');
      cy.contains('p', 'Net Standard Pay').parent().contains('p', '$100,400.00').should('exist');
      cy.contains('p', 'Income Period').parent().contains('p', 'Monthly').should('exist');
      cy.contains('p', 'Gross Annual Income').parent().contains('p', '$120,000.00').should('exist');
      cy.contains('h6', 'Additional Package Elements').should('exist');
      cy.contains('p', 'Overtime Pay').parent().contains('p', '$100.00').should('exist');
      cy.contains('p', 'Bonus').parent().contains('p', '$100.00').should('exist');
      cy.contains('p', 'Commission').parent().contains('p', '$100.00').should('exist');
      cy.contains('p', 'Work Allowance').parent().contains('p', '$100.00').should('exist');
      cy.contains('p', 'On Probation').parent().contains('p', '-').should('exist');
    });

    cy.clickButton('Employment');

    cy.contains('PAYG Employment').click();

    cy.getByName('individualIncome.startDate')
      .clear()
      .type(format(sub(new Date(), { months: 5 }), 'dd/MM/yyyy'));

    cy.getByName('individualIncome.onProbation').should('not.exist');

    cy.getByName('individualIncome.startDate')
      .clear()
      .type(format(sub(new Date(), { years: 5 }), 'dd/MM/yyyy'));

    cy.getByName('individualIncome.endDate')
      .clear()
      .type(format(sub(new Date(), { years: 2 }), 'dd/MM/yyyy'));

    cy.autocomplete('individualIncome.employmentStatus', EmploymentJobStatusOptions);
    cy.getByName('individualIncome.employmentStatus').should('have.value', EmploymentJobStatusOptions.at(-1)?.label);

    cy.getByName('individualIncome.jobTitle').clear().type('Pumpkin Farmer');
    cy.getByName('individualIncome.jobTitle').should('have.value', 'Pumpkin Farmer');

    cy.getByName('individualIncomeEmployerDetails.employerName').clear().type('Pumpkin Farm');
    cy.getByName('individualIncomeEmployerDetails.employerName').should('have.value', 'Pumpkin Farm');

    cy.getByName('individualIncomeEmployerDetails.abn').clear().type('12345678901');
    cy.getByName('individualIncomeEmployerDetails.abn').should('have.value', '12 345 678 901');

    cy.clickButton('Show Manual Address');

    cy.getByData('manual-address-form').should('exist');

    cy.getByName('individualIncomeEmployerDetails.address.streetNumber').clear().type('1');
    cy.getByName('individualIncomeEmployerDetails.address.streetNumber').should('have.value', '1');
    cy.getByName('individualIncomeEmployerDetails.address.streetName').clear().type('Pumpkin');
    cy.getByName('individualIncomeEmployerDetails.address.streetName').should('have.value', 'Pumpkin');
    cy.getByName('individualIncomeEmployerDetails.address.streetType').clear().type('Farm');
    cy.getByName('individualIncomeEmployerDetails.address.streetType').should('have.value', 'Farm');
    cy.getByName('individualIncomeEmployerDetails.address.suburb').clear().type('Pumpkinville');
    cy.getByName('individualIncomeEmployerDetails.address.suburb').should('have.value', 'Pumpkinville');
    cy.getByName('individualIncomeEmployerDetails.address.postcode').clear().type('1234');
    cy.getByName('individualIncomeEmployerDetails.address.postcode').should('have.value', '1234');

    cy.autocomplete('individualIncomeEmployerDetails.address.state', Object.values(stateOptions));
    cy.getByName('individualIncomeEmployerDetails.address.state').should('have.value', stateOptions.at(-1)?.label);

    cy.worker([
      http.get(
        `http://localhost/applications/${application.get.guid}/forms/incomes/people/${person.initial.id}`,
        () => {
          return HttpResponse.json({ ...incomes.get, previousIncomes: [incomes.incomes[1]] });
        }
      ),
    ]);

    cy.clickByData('primaryAction');

    cy.getByData('previous-income-table').within(() => {
      cy.get('tbody').children().should('have.length', 2);

      cy.contains('td', 'PAYG Employment').should('exist');
      cy.contains('td', 'Contract').should('exist');
      cy.contains('td', 'Pumpkin Farmer').should('exist');
      cy.contains('td', '25/11/2019').should('exist');
      cy.contains('td', '25/11/2022').should('exist');
      cy.contains('td', '3 years').should('exist');

      cy.clickByData('expand-row');

      cy.contains('p', 'Income Situation').should('exist');
      cy.contains('p', 'Previous').should('exist');
      cy.contains('p', 'Start Date').parent().contains('p', '25/11/2019').should('exist');
      cy.contains('p', 'End Date').parent().contains('p', '25/11/2022').should('exist');
      cy.contains('p', 'Time').parent().contains('p', '3 years').should('exist');
      cy.contains('p', 'Employment Status').parent().contains('p', 'Contract').should('exist');
      cy.contains('p', 'Job Title').parent().contains('p', 'Pumpkin Farmer').should('exist');
      cy.contains('p', 'Employer Name').parent().contains('p', 'Pumpkin Farm').should('exist');
      cy.contains('p', 'ABN').parent().contains('p', '12 345 678 901').should('exist');
      cy.contains('p', 'Address')
        .parent()
        .contains('p', '1 Pumpkin Farm, Pumpkinville, Western Australia, 1234')
        .should('exist');
      cy.contains('h6', 'Base Salary / Wage Details').should('not.exist');
      cy.contains('p', 'Net Standard Pay').should('not.exist');
      cy.contains('p', 'Income Period').should('not.exist');
      cy.contains('p', 'Gross Annual Income').should('not.exist');
      cy.contains('h6', 'Additional Package Elements').should('not.exist');
      cy.contains('p', 'Overtime Pay').should('not.exist');
      cy.contains('p', 'Bonus').should('not.exist');
      cy.contains('p', 'Commission').should('not.exist');
      cy.contains('p', 'Work Allowance').should('not.exist');
      cy.contains('p', 'On Probation').should('not.exist');
    });
  });

  it('can complete the assets and liabilities step', () => {
    // STEP: ASSETS AND LIABILITIES STEP
    cy.navigateTo(`/v2/applications/${application.get.guid}/individual/assets-and-liabilities`);

    cy.contains('h2', 'Assets & Liabilities').should('be.visible');

    const paths = new Set<string>();

    const traverseTypeSelector = ({
      level,
      parentLabel = null,
      assertion,
      backButton = 'NavigationBackButton',
    }: {
      // eslint-disable-next-line @typescript-eslint/no-explicit-any
      level: any[];
      parentLabel?: string | null;
      // eslint-disable-next-line @typescript-eslint/no-explicit-any
      assertion: () => Cypress.Chainable<any>;
      startButton?: string;
      backButton?: string;
    }) => {
      for (const [index, item] of level.entries()) {
        cy.letItCook(500);

        cy.getByData('type-selector').within(($selector) => {
          if (
            $selector.find(`[data-testid="${item.label}-type-selector-collapse"]`).length > 0 &&
            $selector.find(`[data-testid="${item.label}-type-selector-collapse"]`).is(':visible')
          ) {
            cy.getByData(`${item.label}-type-selector-collapse`).within(() => {
              cy.containsExact(item.label).click();
            });
          } else {
            cy.containsExact(item.label).click();
          }
        });

        if (item.children) {
          paths.add(item.label);
          traverseTypeSelector({ level: item.children, parentLabel: item.label, assertion });
        } else {
          assertion();
          cy.clickByData(backButton);
        }

        if (index === level.length - 1) {
          if (parentLabel) {
            paths.delete(parentLabel);
          }
        } else {
          for (const path of paths) {
            cy.containsExact(path).click();
          }
        }
      }
    };

    cy.clickButton('Add');

    traverseTypeSelector({
      level: AssetsAndLiabilitiesTypes,
      assertion: () => cy.contains('Add Record').should('exist'),
    });

    paths.clear();
  });

  it('can complete the expenses step', () => {
    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}/forms/expenses/living`, () => {
        return HttpResponse.json(expenses.initial);
      }),
    ]);

    cy.navigateTo(`/v2/applications/${application.get.guid}/individual/expenses`);

    // STEP: EXPENSES STEP
    cy.contains('h2', 'Expenses').should('exist');
    cy.contains('Monthly Household Living Expenses').should('exist');

    cy.getByName('otherGeneralLiving.groceriesFoodAndAlcohol').clear();
    cy.getByName('otherGeneralLiving.groceriesFoodAndAlcohol').type('100');

    cy.getByName('vehicleRunningCosts.motorVehicleMaintenance').clear().type('100');
    cy.getByName('utilitiesAndCommunications.electricity').clear().type('100');
    cy.getByName('otherGeneralLiving.recreationAndEntertainment').clear().type('100');
    cy.getByName('utilitiesAndCommunications.phoneAndInternet').clear().type('100');
    cy.getByName('education.earlyChildhoodEducation').clear().type('100');
    cy.getByName('otherGeneralLiving.familyMaintenance').clear().type('100');
    cy.getByName('insurances.homeAndContentsInsurance').clear().type('100');
    cy.getByName('education.publicSchooling').clear().type('100');
    cy.getByName('otherGeneralLiving.otherGeneralLiving').clear().type('100');

    cy.getByName('otherGeneralLiving.groceriesFoodAndAlcohol').should('have.value', '100');
    cy.getByName('vehicleRunningCosts.motorVehicleMaintenance').should('have.value', '100');
    cy.getByName('utilitiesAndCommunications.electricity').should('have.value', '100');
    cy.getByName('otherGeneralLiving.recreationAndEntertainment').should('have.value', '100');
    cy.getByName('utilitiesAndCommunications.phoneAndInternet').should('have.value', '100');
    cy.getByName('education.earlyChildhoodEducation').should('have.value', '100');
    cy.getByName('otherGeneralLiving.familyMaintenance').should('have.value', '100');
    cy.getByName('insurances.homeAndContentsInsurance').should('have.value', '100');
    cy.getByName('education.publicSchooling').should('have.value', '100');
    cy.getByName('otherGeneralLiving.otherGeneralLiving').should('have.value', '100');

    cy.contains('$ 1,000').should('exist');

    cy.clickByData('primaryAction');
  });

  it('can complete the references step', () => {
    // STEP: REFERENCES STEP
    const addAddress = () => {
      cy.contains('Show Manual Address').click();
      cy.getByName('address.streetNumber').clear().type('14');
      cy.getByName('address.streetName').clear().type('Lightsview');
      cy.getByName('address.streetType').clear().type('Avenue');
      cy.getByName('address.suburb').clear().type('Lightsview');
      cy.getByName('address.state').clear().type('South Australia');
      cy.getByName('address.postcode').clear().type('5085');
    };

    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}/forms/references`, () => {
        return HttpResponse.json(references.initial);
      }),
    ]);
    cy.navigateTo(`/v2/applications/${application.get.guid}/individual/references`);

    cy.getByData('page-loader').should('not.exist');

    cy.getByData('references-table').should('exist');
    cy.getByData('references-table').find('tbody').find('tr').should('have.length', 1);

    cy.clickByData('page-reference-button');

    for (const referenceType of referenceTypes) {
      cy.getByData('type-selector').within(() => {
        cy.contains(referenceType.label).should('exist');
        cy.contains(referenceType.label).click();
      });

      cy.contains(`Add ${referenceType.label} Reference`).should('exist');
      cy.clickByData('NavigationBackButton');

      cy.getByData('type-selector').within(() => {
        cy.contains(referenceType.label).should('exist');
        cy.contains(referenceType.label).click();
      });

      cy.contains(`Add ${referenceType.label} Reference`).should('exist');
      cy.clickByData('secondaryAction');
      cy.clickButton('Reference');
    }

    cy.resetWorker();

    cy.contains('Accountant').click();
    cy.getByName('relationship').should('exist').should('be.disabled');
    cy.getByName('businessName').should('exist');
    cy.getByName('businessName').clear().type('Pumpkin Farm');
    cy.getByName('name').clear().type('Bob Pumpkin');
    cy.getByName('phone').clear().type('0411111111');
    cy.getByName('email').clear().type('b.pumpkin@pumpkins.com');

    addAddress();

    cy.clickByData('primaryAction');

    cy.getByData('references-table').within(() => {
      cy.contains('Accountant').should('exist');
      cy.contains('Bob Pumpkin').should('exist');
      cy.contains('0411 111 111').should('exist');
      cy.contains('Pumpkin Farm').should('exist');
      cy.contains('b.pumpkin@pumpkins.com').should('exist');
    });

    cy.getByData('references-table').find('tbody').find('tr').eq(0).find('button').click();
    cy.contains('p', 'Edit').click();

    cy.getByName('relationship').should('exist').should('be.disabled');
    cy.getByName('businessName').should('exist');
    cy.getByName('businessName').clear().type('Pumpkin Farm Edit');
    cy.getByName('name').clear().type('Bob Pumpkin Edit');
    cy.getByName('phone').clear().type('0411111123');
    cy.getByName('email').clear().type('b.pumpkin@edit.com');

    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}/forms/references`, () => {
        const updatedReferences = [
          {
            ...references.get.at(0),
            id: '253847796460273664',
            businessName: 'Pumpkin Farm Edit',
            name: 'Bob Pumpkin Edit',
            phone: '0411111123',
            email: 'b.pumpkin@edit.com',
          },
          ...references.get.slice(1),
        ];

        return HttpResponse.json(updatedReferences);
      }),
    ]);

    cy.clickByData('primaryAction');

    cy.getByData('references-table').within(() => {
      cy.contains('Accountant').should('exist');
      cy.contains('Bob Pumpkin Edit').should('exist');
      cy.contains('0411 111 123').should('exist');
      cy.contains('Pumpkin Farm Edit').should('exist');
      cy.contains('b.pumpkin@edit.com').should('exist');
    });

    cy.getByData('references-table').find('tbody').find('tr').eq(0).find('button').click();
    cy.contains('Delete').click();
    cy.contains('Delete Reference?').should('exist');
    cy.clickButton('Cancel');
    cy.contains('Delete Reference?').should('not.exist');
    cy.getByData('references-table').find('tbody').find('tr').eq(0).find('button').click();

    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}/forms/references`, () => {
        return HttpResponse.json([]);
      }),
    ]);

    cy.contains('Delete').click();
    cy.clickButton('Delete');
    cy.contains('Delete Reference?').should('not.exist');
    cy.contains('No references found').should('exist');
  });
});
