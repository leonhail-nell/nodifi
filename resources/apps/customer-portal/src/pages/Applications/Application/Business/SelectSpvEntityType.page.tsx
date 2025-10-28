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
} from '@nodifi/ui';
import { Link, useNavigate, useParams } from 'react-router-dom';

const SelectSpvEntityType = () => {
  const navigate = useNavigate();
  const { application } = useParams();
  const { onBackNavigation, backNavigationLabel } = useNavigation({
    onNavigate: () => navigate(paths.applications.application.business.href(application || '')),
    navigateLabel: 'Application',
  });

  if (!application) {
    console.error('Application ID is missing in the URL parameters.');

    return null;
  }

  return (
    <PageContainer size={'md'} disableGutters={false}>
      <PageHeader>
        <NavigationBack label={backNavigationLabel} onClick={onBackNavigation} />
        <PageTitle title={'Add Entity'} />
      </PageHeader>
      <PageContent>
        <LayoutGrid breakPoints={{ xs: 12, sm: 6 }} spacing={3}>
          <Link to={paths.applications.application.business.entities.create.business.href(application)}>
            <NavigationCard title={'Business'} variant={'outlined'} icon={BusinessOutlined} noWrapText={false} />
          </Link>
          <Link to={paths.applications.application.business.entities.create.individual.href(application)}>
            <NavigationCard title={'Individual'} variant={'outlined'} icon={PeopleOutline} noWrapText={false} />
          </Link>
        </LayoutGrid>
      </PageContent>
    </PageContainer>
  );
};

export default SelectSpvEntityType;
