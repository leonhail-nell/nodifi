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

const ServiceabilityCalculator = () => {
  const { isNodifiCRM } = useRouteLoaderData<CrmLoaderData>(paths.tools.path);

  return (
    <PageContainer size={'xl'} disableGutters={false}>
      <PageHeader>
        <NavigationBack label="Tools" to={paths.tools.href()} hide={isNodifiCRM} />
        <PageTitle title="Servicing Calculator" />
      </PageHeader>

      <PageContent>
        <ServiceabilityCalculatorForm />
      </PageContent>
    </PageContainer>
  );
};

export default ServiceabilityCalculator;
