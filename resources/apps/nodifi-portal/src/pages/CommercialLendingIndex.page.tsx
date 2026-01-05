import Add from '@mui/icons-material/Add';
import Settings from '@mui/icons-material/Settings';
import { CrmLoaderData } from '@nodifi/loaders';
import { nodifiPortalPaths as paths } from '@nodifi/paths/apps/nodifi-portal.paths';
import {
  ActionButtons,
  CommercialLendingTable,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  PageTitleActionButtons,
  useFeatureAccess,
  useRouteLoaderData,
} from '@nodifi/ui';
import { useMemo } from 'react';

const CommercialLendingIndex = () => {
  const { isCRM, isMyCRM } = useRouteLoaderData<CrmLoaderData>(paths.commercialLendingCreditPaper.path);
  const { isAccessible } = useFeatureAccess();

  const pageActions = useMemo((): ActionButtons[] => {
    if (isMyCRM && isAccessible('canViewGroups')) {
      return [
        {
          label: 'Branding Settings',
          startIcon: Settings,
          onClick: () => (window.location.href = '/settings/group'),
        },
      ];
    }

    if (!isCRM) {
      return [
        {
          label: 'Credit Paper',
          startIcon: Add,
          onClick: () => (window.location.href = '/credit-paper/create'),
        },
      ];
    }

    return [];
  }, [isCRM, isMyCRM, isAccessible]);

  return (
    <PageContainer size={'xl'} disableGutters={false}>
      <PageHeader>
        <PageTitle title="Credit Papers" endAdornment={<PageTitleActionButtons actions={pageActions} />} />
      </PageHeader>

      <PageContent>
        <CommercialLendingTable />
      </PageContent>
    </PageContainer>
  );
};

export default CommercialLendingIndex;
