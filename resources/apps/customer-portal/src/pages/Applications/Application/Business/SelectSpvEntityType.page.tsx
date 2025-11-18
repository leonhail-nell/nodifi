import { NavigationBack } from '@/components/common/NavigationBack.component';
import BusinessOutlined from '@mui/icons-material/BusinessOutlined';
import PeopleOutline from '@mui/icons-material/PeopleOutline';
import { customerPortalPaths as paths } from '@nodifi/paths/apps/customer-portal.paths';
import {
  LayoutGrid,
  NavigationCard,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  useNavigation,
  useValidatedParams,
} from '@nodifi/ui';
import { Link, useMatch, useNavigate } from 'react-router-dom';

const SelectSpvEntityType = () => {
  const navigate = useNavigate();
  const { application } = useValidatedParams('application');
  const isGuarantorRoutes = useMatch('/applications/:application/individual/guarantor/*');
  const { onBackNavigation, backNavigationLabel } = useNavigation({
    onNavigate: () =>
      isGuarantorRoutes
        ? navigate(paths.applications.application.individual.guarantor.href(application))
        : navigate(paths.applications.application.business.href(application)),
    navigateLabel: isGuarantorRoutes ? 'Guarantors' : 'Business',
  });

  return (
    <PageContainer size={'md'} disableGutters={false}>
      <PageHeader>
        <NavigationBack label={backNavigationLabel} onClick={onBackNavigation} />
        <PageTitle title={'Add Entity'} />
      </PageHeader>
      <PageContent>
        <LayoutGrid breakPoints={{ xs: 12, sm: 6 }} spacing={3}>
          <Link
            to={
              isGuarantorRoutes
                ? paths.applications.application.individual.guarantor.create.business.href(application)
                : paths.applications.application.business.entities.create.business.href(application)
            }
          >
            <NavigationCard title={'Business'} variant={'outlined'} icon={BusinessOutlined} noWrapText={false} />
          </Link>
          <Link
            to={
              isGuarantorRoutes
                ? paths.applications.application.individual.guarantor.create.individual.href(application)
                : paths.applications.application.business.entities.create.individual.href(application)
            }
          >
            <NavigationCard title={'Individual'} variant={'outlined'} icon={PeopleOutline} noWrapText={false} />
          </Link>
        </LayoutGrid>
      </PageContent>
    </PageContainer>
  );
};

export default SelectSpvEntityType;
