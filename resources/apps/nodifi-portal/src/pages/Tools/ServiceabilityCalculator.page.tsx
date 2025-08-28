import { CrmLoaderData } from '@/routes/loaders/crmLoader';
import { paths } from '@/routes/paths';
import {
  NavigationBack,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  ServiceabilityCalculatorForm,
  useRouteLoaderData,
} from '@nodifi/ui';
import { useNavigate } from 'react-router-dom';

const ServiceabilityCalculator = () => {
  const navigate = useNavigate();
  const { isNodifiCRM } = useRouteLoaderData<CrmLoaderData>(paths.tools.path);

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
