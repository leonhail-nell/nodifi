import {
  NavigationBack,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  useCurrentUser,
  YTDPayCalculatorContent,
} from '@nodifi/ui';
import { ReactElement } from 'react';
import { useNavigate } from 'react-router-dom';

const YTDPayCalculator = (): ReactElement => {
  const navigate = useNavigate();
  const { isNodifiCRM } = useCurrentUser();

  return (
    <PageContainer size="md">
      <PageHeader>
        <NavigationBack label="Tools" buttonProps={{ onClick: () => navigate('/tools') }} hide={isNodifiCRM} />
        <PageTitle title="Year to Date Pay Calculator" />
      </PageHeader>

      <PageContent>
        <YTDPayCalculatorContent />
      </PageContent>
    </PageContainer>
  );
};

export default YTDPayCalculator;
