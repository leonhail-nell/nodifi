import {
  NavigationBack,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  ServiceabilityCalculatorForm,
  useCurrentUser,
} from '@nodifi/ui';
import { useNavigate } from 'react-router-dom';

const ServiceabilityCalculator = () => {
  const navigate = useNavigate();
  const { isNodifiCRM } = useCurrentUser();

  return (
    <PageContainer size={'xl'} disableGutters={false}>
      <PageHeader>
        <NavigationBack label="Tools" buttonProps={{ onClick: () => navigate('/tools') }} hide={isNodifiCRM} />
        <PageTitle title="Servicing Calculator" />
      </PageHeader>

      <PageContent>
        <ServiceabilityCalculatorForm />
      </PageContent>
    </PageContainer>
  );
};

export default ServiceabilityCalculator;
