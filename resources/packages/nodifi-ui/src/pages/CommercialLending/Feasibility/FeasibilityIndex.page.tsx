import Add from '@mui/icons-material/Add';
import { ReactElement, useMemo } from 'react';
import { useNavigate } from 'react-router-dom';
import {
  FeasibilityTable,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  PageTitleProps,
} from '../../../components';

export const FeasibilityIndex = (): ReactElement => {
  const navigate = useNavigate();

  const pageActions = useMemo((): PageTitleProps['actions'] => {
    return [
      {
        label: 'Tool',
        icon: Add,
        onClick: () => navigate('./tools'),
      },
    ];
  }, [navigate]);

  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader>
        <PageTitle title={'Feasibility'} actions={pageActions} />
      </PageHeader>

      <PageContent>
        <FeasibilityTable />
      </PageContent>

      <PageActions
        primaryAction={{
          text: 'Next',
          onClick: () => navigate('../scenarios'),
        }}
        tertiaryAction={{
          text: 'Back',
          onClick: () => navigate('../discovery'),
        }}
      />
    </PageContainer>
  );
};
export default FeasibilityIndex;
