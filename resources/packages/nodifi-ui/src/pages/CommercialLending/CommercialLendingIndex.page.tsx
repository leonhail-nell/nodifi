import Add from '@mui/icons-material/Add';
import Settings from '@mui/icons-material/Settings';
import { useMemo } from 'react';
import {
  CommercialLendingTable,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  PageTitleProps,
} from '../../components';
import { NodifiIntegrations } from '../../constants';
import { useEmbed, useFeatureAccess } from '../../hooks';

export const CommercialLendingIndex = () => {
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
    <PageContainer>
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
