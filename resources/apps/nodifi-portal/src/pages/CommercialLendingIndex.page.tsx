import { CrmLoaderData } from '@/routes/loaders/crmLoader';
import { paths } from '@/routes/paths';
import Add from '@mui/icons-material/Add';
import Settings from '@mui/icons-material/Settings';
import {
  CommercialLendingTable,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  PageTitleProps,
  useFeatureAccess,
  useRouteLoaderData,
} from '@nodifi/ui';
import { useMemo } from 'react';

const CommercialLendingIndex = () => {
  const { isCRM, isMyCRM } = useRouteLoaderData<CrmLoaderData>(paths.commercialLendingCreditPaper.path);
  const { isAccessible } = useFeatureAccess();

  const pageActions: PageTitleProps['actions'] = useMemo(() => {
    if (isMyCRM && isAccessible('canViewGroups')) {
      return [
        {
          label: 'Branding Settings',
          icon: Settings,
          onClick: () => (window.location.href = '/settings/group'),
        },
      ];
    }

    if (!isCRM) {
      return [
        {
          label: 'Credit Paper',
          icon: Add,
          onClick: () => (window.location.href = '/credit-paper/create'),
        },
      ];
    }
  }, [isCRM, isMyCRM, isAccessible]);

  return (
    <PageContainer size={'xl'} disableGutters={false}>
      <PageHeader>
        <PageTitle title="Credit Papers" actions={pageActions} />
      </PageHeader>

      <PageContent>
        <CommercialLendingTable />
      </PageContent>
    </PageContainer>
  );
};

export default CommercialLendingIndex;
