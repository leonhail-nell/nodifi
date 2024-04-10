import { useRouter } from '@/hooks';
import { CreateCreditPaper, EnquiryIndex } from '@/pages';
import { BaseProvider, NavigationProvider } from '@/providers';
import { HttpResponse, http } from 'msw';
import { RouteObject, RouterProvider } from 'react-router-dom';
import { AccessibleGroupsData, AccessibleUsersData, ApplicationData } from './CreateCreditPaper.fixtures';

const routes = (): RouteObject[] => [
  {
    path: '/credit-paper/create',
    element: <CreateCreditPaper />,
  },
  {
    path: '/v2/applications/:application',
    element: <NavigationProvider />,
    children: [
      {
        path: 'enquiry',
        element: <EnquiryIndex />,
      },
    ],
  },
];

describe('CreateCreditPaper', () => {
  const WrappedComponent = () => {
    const router = useRouter(routes(), ['/credit-paper/create'], true);
    return (
      <BaseProvider baseUrl={'http://localhost/'} token={''}>
        <RouterProvider router={router} />
      </BaseProvider>
    );
  };

  before(() => {
    cy.mockEndpoint([
      http.get('http://localhost/users/accessible-users', () => {
        return HttpResponse.json(AccessibleUsersData);
      }),
      http.get('http://localhost/users/accessible-groups', () => {
        return HttpResponse.json(AccessibleGroupsData);
      }),
      http.post('http://localhost/applications', () => {
        return HttpResponse.json(ApplicationData);
      }),
    ]);
  });

  beforeEach(() => {
    cy.mount(<WrappedComponent />);
  });

  it('renders create credit paper form', () => {
    cy.contains('New Credit Paper').should('exist');
    cy.contains('Application Owner').should('exist');
    cy.contains('Owner').should('exist');
    cy.contains('Group').should('exist');
    cy.contains('Create Application').should('exist');
  });
});
