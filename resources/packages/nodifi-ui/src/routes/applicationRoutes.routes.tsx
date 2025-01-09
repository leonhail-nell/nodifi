import { ApplicationErrorBoundary } from '@/components';
import {
  AddSecurity,
  AmortisationCalculator,
  ApplicationDetails,
  ApplicationLayout,
  BrokerageAndOriginationFeeInvoiceIndex,
  CommercialLendingIndex,
  CreateCreditPaper,
  CreditPapers,
  Documents,
  EditBidDocument,
  EditCpdDocument,
  EditSecurity,
  Entities,
  EntitiesLayout,
  Feasibility,
  GenerateDocument,
  IndividualNode,
  LoanDetails,
  NewApplicationQuote,
  Quotes,
  SecuritiesIndex,
  Servicing,
  TaxInvoiceRequestIndex,
} from '@/pages';
import { NavigationProvider } from '@/providers/NavigationProvider';
import {
  ApplicationLoader,
  ApplicationQuoteLoader,
  CommercialApplicationLoader,
  EntitiesLoader,
  businessApplicationRoutes,
  commercialLendingRoutes,
  individualApplicationRoutes,
} from '@/routes';
import { RouteObject } from 'react-router-dom';

export const applicationRoutes = (): RouteObject[] => [
  {
    path: `v2/applications/:application`,
    errorElement: <ApplicationErrorBoundary />,
    children: [
      {
        element: <NavigationProvider />,
        children: [
          {
            index: true,
            element: <ApplicationLoader />,
          },
          ...commercialLendingRoutes(),
          ...individualApplicationRoutes(),
          ...businessApplicationRoutes(),
        ],
      },
      {
        element: <ApplicationLayout />,
        children: [
          {
            path: 'loan-details',
            element: <LoanDetails />,
          },
          {
            path: 'securities',
            element: <SecuritiesIndex />,
          },
          {
            path: 'servicing',
            element: <Servicing />,
          },
          {
            path: 'application',
            element: <ApplicationDetails />,
          },
          {
            path: 'documents',
            element: <Documents />,
          },
          {
            path: 'quotes',
            element: <Quotes />,
          },
          {
            path: 'entities',
            element: <EntitiesLoader />,
            children: [
              {
                path: ':structure',
                element: <EntitiesLayout />,
                children: [
                  {
                    index: true,
                    element: <Entities />,
                  },
                  {
                    path: ':node',
                    children: [
                      {
                        path: 'details',
                        element: <IndividualNode />,
                      },
                    ],
                  },
                ],
              },
            ],
          },
          {
            path: 'feasibility',
            element: <CommercialApplicationLoader />,
            children: [
              {
                index: true,
                element: <Feasibility />,
              },
            ],
          },
          {
            path: 'credit-papers',
            element: <CommercialApplicationLoader />,
            children: [
              {
                index: true,
                element: <CreditPapers />,
              },
            ],
          },
        ],
      },
      {
        path: 'loan-calculator',
        element: <AmortisationCalculator />,
      },
      {
        path: 'cpdd',
        element: <EditCpdDocument />,
      },
      {
        path: 'bid',
        element: <EditBidDocument />,
      },
      {
        path: 'generate-documents',
        children: [
          {
            index: true,
            element: <GenerateDocument />,
          },
          {
            path: 'tax-invoice-request',
            element: <TaxInvoiceRequestIndex />,
          },
          {
            path: 'brokerage-origination-fee-invoice',
            element: <BrokerageAndOriginationFeeInvoiceIndex />,
          },
        ],
      },
      {
        path: 'securities',
        children: [
          {
            path: 'create',
            element: <AddSecurity />,
          },
          {
            path: ':security',
            element: <EditSecurity />,
          },
        ],
      },
      {
        path: 'quotes',
        children: [
          {
            path: 'new',
            element: <NewApplicationQuote />,
          },
          {
            path: ':quote',
            element: <ApplicationQuoteLoader />,
          },
        ],
      },
    ],
  },
  {
    path: 'credit-paper',
    children: [
      {
        index: true,
        element: <CommercialLendingIndex />,
      },
      {
        path: 'create',
        element: <CreateCreditPaper />,
      },
    ],
  },
];
