import { CrmLoaderData } from '@nodifi/loaders';
import { tools as paths } from '@nodifi/paths/shared/tools.paths';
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
        <PageTitle
          startAdornment={<NavigationBack label="Tools" to={paths.tools.href()} hide={isNodifiCRM} />}
          title="Servicing Calculator"
        />
      </PageHeader>

      <PageContent>
        <ServiceabilityCalculatorForm />
      </PageContent>
    </PageContainer>
  );
};

export default ServiceabilityCalculator;
