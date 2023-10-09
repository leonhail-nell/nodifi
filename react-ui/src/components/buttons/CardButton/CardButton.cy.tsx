import { MockClient, withBaseProviders } from '@/utils';
import { CardButton } from './CardButton.component';

describe('CardButton', () => {
  const client = new MockClient().mockEndpoint('get', 'ping').withResponse({ ping: 'pong' });

  it('renders', () => {
    const WrappedComponent = withBaseProviders(CardButton, client);

    cy.mount(<WrappedComponent />);
    cy.get('button').should('exist');
  });
});
