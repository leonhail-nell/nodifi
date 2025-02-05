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
  LoanDetails,
  NewApplicationQuote,
  Quotes,
  SecuritiesIndex,
  Servicing,
  SubmitToLender,
  TaxInvoiceRequestIndex,
} from '@/pages';
import { NavigationProvider } from '@/providers/NavigationProvider';
import {
  ApplicationLoader,
  ApplicationQuoteLoader,
  EntitiesLoader,
  IndividualNodeLoader,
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
        index: true,
        element: <ApplicationLoader />,
      },
      {
        element: <NavigationProvider />,
        children: [...commercialLendingRoutes(), ...individualApplicationRoutes(), ...businessApplicationRoutes()],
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
                        element: <IndividualNodeLoader />,
                      },
                    ],
                  },
                ],
              },
            ],
          },
          {
            path: 'feasibility',
            element: <Feasibility />,
          },
          {
            path: 'credit-papers',
            element: <CreditPapers />,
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
      {
        path: 'submit-to-lender',
        element: <SubmitToLender />,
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
