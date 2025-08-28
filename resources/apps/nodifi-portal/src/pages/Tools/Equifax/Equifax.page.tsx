import { CrmLoaderData } from '@/routes/loaders/crmLoader';
import { paths } from '@/routes/paths';
import {
  EquifaxContent,
  LenderResultsLogo,
  NavigationBack,
  PageContainer,
  PageHeader,
  PageTitle,
  useRouteLoaderData,
} from '@nodifi/ui';
import { useNavigate } from 'react-router-dom';

const Equifax = () => {
  const navigate = useNavigate();
  const { isNodifiCRM } = useRouteLoaderData<CrmLoaderData>(paths.tools.path);

  return (
    <PageContainer size={'xl'} disableGutters={false}>
      <PageHeader>
        <NavigationBack label="Tools" buttonProps={{ onClick: () => navigate('/tools') }} hide={isNodifiCRM} />
        <PageTitle
          logo={{
            src: LenderResultsLogo.equifax,
            alt: 'Equifax',
          }}
        />
      </PageHeader>
      <EquifaxContent />
    </PageContainer>
  );
};

export default Equifax;
