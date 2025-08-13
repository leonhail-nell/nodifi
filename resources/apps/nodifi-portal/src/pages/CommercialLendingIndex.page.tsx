import Add from '@mui/icons-material/Add';
import Settings from '@mui/icons-material/Settings';
import {
  CommercialLendingTable,
  NodifiIntegrations,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  PageTitleProps,
  useEmbed,
  useFeatureAccess,
} from '@nodifi/ui';
import { useMemo } from 'react';

const CommercialLendingIndex = () => {
  const { embed } = useEmbed();
  const { isAccessible } = useFeatureAccess();

  const pageActions: PageTitleProps['actions'] = useMemo(() => {
    if (embed === NodifiIntegrations.mycrm && isAccessible('canViewGroups')) {
      return [
        {
          label: 'Branding Settings',
          icon: Settings,
          onClick: () => (window.location.href = '/settings/group'),
        },
      ];
    }

    if (!embed) {
      return [
        {
          label: 'Credit Paper',
          icon: Add,
          onClick: () => (window.location.href = '/credit-paper/create'),
        },
      ];
    }
  }, [embed, isAccessible]);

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
