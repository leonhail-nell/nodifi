import { clientApi } from '@nodifi/client-api';
import { nodifiPortalPaths as paths } from '@nodifi/paths/apps/nodifi-portal.paths';
import { getSearchParamsFromRequest } from '@nodifi/utils';
import { LoaderFunctionArgs, redirect } from 'react-router';

export const nodifiCRMRedirectRoutes = () => [
  {
    path: '/glass-guide',
    loader: ({ request }: LoaderFunctionArgs) =>
      redirect(`${paths.tools.autograb.href()}${getSearchParamsFromRequest(request)}`),
  },
  {
    path: '/autograb',
    loader: ({ request }: LoaderFunctionArgs) =>
      redirect(`${paths.tools.autograb.href()}${getSearchParamsFromRequest(request)}`),
  },
  {
    path: '/abn-lookup',
    loader: ({ request }: LoaderFunctionArgs) =>
      redirect(`${paths.tools.abnLookup.href()}${getSearchParamsFromRequest(request)}`),
  },
  {
    path: '/servicing-calculator',
    loader: ({ request }: LoaderFunctionArgs) =>
      redirect(`${paths.tools.servicingCalculator.href()}${getSearchParamsFromRequest(request)}`),
  },
  {
    path: '/ytd-pay-calculator',
    loader: ({ request }: LoaderFunctionArgs) =>
      redirect(`${paths.tools.ytdPayCalculator.href()}${getSearchParamsFromRequest(request)}`),
  },
  {
    path: '/property-development-funding-worksheet',
    loader: ({ request }: LoaderFunctionArgs) =>
      redirect(`${paths.tools.propertyDevelopmentFundingWorksheet.href()}${getSearchParamsFromRequest(request)}`),
  },
  {
    path: '/statement-of-position',
    loader: ({ request }: LoaderFunctionArgs) =>
      redirect(`${paths.tools.statementOfPosition.href()}${getSearchParamsFromRequest(request)}`),
  },
  {
    path: '/bas-calculator',
    loader: ({ request }: LoaderFunctionArgs) =>
      redirect(`${paths.tools.basCalculator.href()}${getSearchParamsFromRequest(request)}`),
  },
  {
    path: '/equifax',
    loader: ({ request }: LoaderFunctionArgs) =>
      redirect(`${paths.tools.equifax.href()}${getSearchParamsFromRequest(request)}`),
  },
  {
    path: '/applications/:application/sms-widget',
    loader: ({ request, params }: LoaderFunctionArgs) =>
      redirect(
        `${paths.applications.application.smsWidget.href(params.application ?? '')}${getSearchParamsFromRequest(request)}`
      ),
  },
  {
    path: '/agreements-for-groups/:group',
    loader: async ({ params }: LoaderFunctionArgs) => {
      const data = await clientApi.get<App.ReferralHubs.Data.ReferralHubOwnedAgreementData>(
        `referral-hubs/agreements-for-group/${params.group}`
      );

      return redirect(`/marketplace/owned/${data.agreement.id}`);
    },
  },
];
