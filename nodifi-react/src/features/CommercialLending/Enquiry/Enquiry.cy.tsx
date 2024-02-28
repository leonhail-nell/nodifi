import { Enquiry } from '@/features';
import { BaseProvider } from '@/providers';
import { BusinessDataFactory, LenderDataFactory, RoleDataFactory } from '@/utils/Factories';
import { orderBy } from 'lodash';
import { HttpResponse, http } from 'msw';
import { MemoryRouter } from 'react-router-dom';

describe('Enquiry', () => {
  const application = '69a93505-8f2b-4bc1-8dd5-0f1539660770';

  const WrappedComponent = () => (
    <BaseProvider baseUrl={'http://localhost/'} token={''}>
      <Enquiry />
    </BaseProvider>
  );

  const keyContacts = RoleDataFactory.examplePerson().createMany(8);
  const lenders = LenderDataFactory.createMany(8);

  before(() => {
    cy.mockEndpoint([
      http.get(`http://localhost/applications/${application}/enquiry/key-contacts`, () => {
        return HttpResponse.json(keyContacts);
      }),
      http.get('http://localhost/documents/lenders', () => {
        return HttpResponse.json(lenders);
      }),
      http.get(`http://localhost/applications/${application}/enquiry/entities`, () => {
        return HttpResponse.json(BusinessDataFactory.createMany(6));
      }),
    ]);
  });

  beforeEach(() =>
    cy.mount(
      <MemoryRouter initialEntries={[`/application/${application}/enquiry`]}>
        <WrappedComponent />
      </MemoryRouter>
    )
  );

  it('renders with a list of key contacts ordered by name', () => {
    cy.get('[data-testid="key-contacts-table"]').should('exist').find('tbody').find('tr').should('have.length', 8);

    const nameAsc = orderBy(keyContacts, 'title', 'asc');
    cy.get('[data-testid="key-contacts-table"]')
      .find('tbody')
      .find('tr>td')
      .then((element) => Cypress._.map(element, 'innerText'))
      .should((rows) => {
        const offset = 5;
        nameAsc.every((data, index) => {
          index = index === 0 ? 1 : index + offset;
          expect(data.title).eq(rows[index]);
        });
      });
  });

  it('allows the user to sort by role name', () => {
    cy.get('[data-testid="key-contacts-table"]').should('exist').find('tbody').find('tr').should('have.length', 8);

    const roleAsc = orderBy(keyContacts, 'kind.name', 'asc');
    cy.get('[data-testid="key-contacts-table"]')
      .find('tbody')
      .find('tr>td')
      .then((element) => Cypress._.map(element, 'innerText'))
      .should((rows) => {
        const roleColumn = roleAsc.map((value) => value.kind?.name);
        expect(rows.filter((_value, index) => index === 0 || index % 5 === 0)).not.to.deep.eq(roleColumn);
      });

    cy.get('[data-testid="key-contacts-table"]').contains('Role').click();

    cy.get('[data-testid="key-contacts-table"]')
      .find('tbody')
      .find('tr>td')
      .then((element) => Cypress._.map(element, 'innerText'))
      .should((rows) => {
        const roleColumn = roleAsc.map((value) => value.kind?.name);
        expect(rows.filter((_value, index) => index === 0 || index % 5 === 0)).to.deep.eq(roleColumn);
      });
  });

  describe('Key Contact Table Actions', () => {
    const name = 'Random Name';

    before(() => {
      cy.mockEndpoint([
        http.get(`http://localhost/applications/${application}/enquiry/key-contacts`, () => {
          return HttpResponse.json([RoleDataFactory.examplePerson(name).create()]);
        }),
        http.get('http://localhost/documents/lenders', () => {
          return HttpResponse.json([]);
        }),
      ]);
    });

    it('can open the key contacts actions for an existing row', () => {
      cy.get('[data-testid="key-contacts-table"]')
        .should('exist')
        .find('tbody')
        .find('tr>td')
        .should('have.length', 5)
        .last()
        .click();

      cy.contains('Edit');
      cy.contains('Delete');
    });

    it('can open the key contacts delete modal', () => {
      cy.get('[data-testid="key-contacts-table"]')
        .should('exist')
        .find('tbody')
        .find('tr>td')
        .should('have.length', 5)
        .last()
        .click();

      cy.contains('Delete').click();

      cy.contains('Delete Key Contact');
      cy.contains(`Are you sure you want to delete the key contact ${name}?`);
    });
  });

  it('shows the button to add a primary borrower if not provided which can be navigated too', () => {
    cy.get('[data-testid="page-borrower-button-change"]').should('not.exist');
    cy.get('[data-testid="page-borrower-button-set"]').should('exist').click();

    cy.contains('Add Primary Borrower');
  });

  describe('With Primary Borrower Selected', () => {
    before(() => {
      cy.mockEndpoint([
        http.get(`http://localhost/applications/${application}/enquiry/primary-borrower/undefined`, () => {
          return HttpResponse.json(BusinessDataFactory.create());
        }),
        http.get(`http://localhost/applications/${application}/enquiry/entities`, () => {
          return HttpResponse.json(BusinessDataFactory.createMany(6));
        }),
      ]);
    });

    it('shows the button change primary borrower option if has existing state', () => {
      cy.get('[data-testid="page-borrower-button-set"]').should('not.exist');

      cy.get('[data-testid="page-borrower-button-change"]').should('exist').contains('Change');
    });

    it('shows the side bar once the change option has been selected which can also be closed', () => {
      cy.get('[data-testid="page-borrower-button-change"]').should('exist').contains('Change').click();

      cy.get('[data-testid="entity-search-drawer"]').should('exist').contains('Select Existing Entity');
      cy.get('[data-testid="entity-search-drawer"]').find('button').contains('Cancel').click();

      cy.get('[data-testid="entity-search-drawer"]').should('not.exist');
    });

    it('shows the updated borrower information once option selected in side bar', () => {
      cy.get('[data-testid="page-borrower-button-change"]').should('exist').contains('Change').click();

      cy.get('[data-testid="entity-search-drawer"]')
        .should('exist')
        .find('div.MuiListItemText-root')
        .first()
        .find('p')
        .first()
        .then((value: JQuery<HTMLParagraphElement>) => {
          const businessName = value.html();
          cy.get('div.MuiListItemText-root').first().click();

          cy.get('[data-testid="entity-search-drawer"]').should('not.exist');
          cy.get('[data-testid="primary-borrower-business-name"]').should('exist').contains(businessName);
        });
    });

    it('can navigate to the edit borrower view', () => {
      cy.get('[data-testid="page-borrower-button-edit"]').should('exist').click();

      cy.contains('Edit Primary Borrower');
    });
  });

  it('shows the text editor fields which each can be updated with different settings', () => {
    const randomText = '12341912 3adasjl$%#$# @#120sdpzxczz~121 ...!';

    cy.get('[data-testid="questionnaire-initial-requirements"]')
      .should('exist')
      .type(randomText)
      .find('div.tiptap')
      .find('p')
      .contains(`${randomText}`);

    cy.get('[data-testid="questionnaire-customer-background"]').should('exist').find('button').first().click();

    cy.get('[data-testid="questionnaire-customer-background"]')
      .type(randomText)
      .find('div.tiptap')
      .find('strong')
      .contains(`${randomText}`);

    cy.get('[data-testid="questionnaire-business-strategy"]').should('exist').find('div.MuiSelect-select').click();

    cy.get('ul.MuiList-root').find('li').eq(2).click();

    cy.get('[data-testid="questionnaire-business-strategy"]')
      .type(randomText)
      .find('div.tiptap')
      .find('h2')
      .contains(`${randomText}`);
  });

  it('prevents the user entering non-digit values into employee count', () => {
    cy.get('[data-testid="questionnaire-number-of-employees"]')
      .should('exist')
      .type('bannanan^~54asdasd3$%.21')
      .find('input')
      .should('have.value', '54,321');
  });

  it('shows the lenders and banking tooltips when hovered', () => {
    cy.get('[data-testid="lenders-primary-bank"]')
      .should('exist')
      .find('svg.MuiSvgIcon-colorInfo')
      .trigger('mouseover');

    cy.clock()
      .tick(1000)
      .get('div.MuiTooltip-tooltip')
      .contains('Nominate the lender(s) where the client has their main business trading accounts and facilities.');
  });

  it('allows the user to select an existing banker', () => {
    cy.get('[data-testid="lenders-primary-bank"]').should('exist').find('input').should('have.value', '').click();

    cy.get('ul#primaryBank-listbox').find('li').first().click();

    cy.get('[data-testid="lenders-primary-bank"]').find('input').should('not.have.value', '');
  });

  it('allows the user to add a new banker', () => {
    const newBank = 'My cool new bank';
    cy.get('[data-testid="lenders-primary-bank"]').should('exist').find('input').should('have.value', '').type(newBank);

    cy.get('[data-testid="lenders-primary-bank"]').find('input').should('have.value', newBank);
  });

  it('allows the user to add multiple lender options', () => {
    for (let i = 0; i < 3; i++) {
      cy.get('[data-testid="lenders-other-lenders-multi"]')
        .should('exist')
        .find('input')
        .should('have.value', '')
        .click();

      cy.get('ul#otherLenders-listbox').find('li').first().click();
    }

    cy.get('[data-testid="lenders-other-lenders-multi"]').find('div.MuiChip-root').should('have.length', 3);
  });

  it('allows the user to add multiple lender options and add multiple extra ones not in list', () => {
    for (let i = 0; i < 3; i++) {
      cy.get('[data-testid="lenders-other-lenders-multi"]').should('exist').find('input').click();

      cy.get('ul#otherLenders-listbox').find('li').first().click();

      const newLender = `My cool new Lender ${i}`;
      cy.get('[data-testid="lenders-other-lenders-multi"]').find('input').type(newLender);
      cy.get('ul#otherLenders-listbox').find('li').first().click();
    }
    cy.get('[data-testid="lenders-other-lenders-multi"]').find('div.MuiChip-root').should('have.length', 6);
  });
});
