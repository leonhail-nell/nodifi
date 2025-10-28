import BusinessOutlined from '@mui/icons-material/BusinessOutlined';
import PeopleOutline from '@mui/icons-material/PeopleOutline';
import { applications as paths } from '@nodifi/paths/shared/applications.paths';
import {
  LayoutGrid,
  NavigationBack,
  NavigationCard,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
} from '@nodifi/ui';
import { Link, useMatch, useParams } from 'react-router-dom';

const EntityStructureSelectEntity = () => {
  const { application } = useParams();
  const isGuarantorRoutes = useMatch('/v2/applications/:application/individual/guarantor/*');

  return (
    <PageContainer size={'xl'} disableGutters={false}>
      <PageHeader paddingX={2}>
        <NavigationBack
          label={'Entity Structure'}
          to={
            isGuarantorRoutes
              ? paths.applications.application.individual.guarantor.href(application)
              : paths.applications.application.business.entityStructure.href(application)
          }
        />
        <PageTitle title={isGuarantorRoutes ? 'Add Guarantor' : 'Add Entity'} />
      </PageHeader>
      <PageContent paddingX={2}>
        <LayoutGrid breakPoints={{ xs: 12, sm: 6, md: 4 }} spacing={3}>
          <Link to={`business`}>
            <NavigationCard title={'Business'} variant="outlined" icon={BusinessOutlined} noWrapText={false} />
          </Link>
          <Link to={`individual`}>
            <NavigationCard title={'Individual'} variant="outlined" icon={PeopleOutline} noWrapText={false} />
          </Link>
        </LayoutGrid>
      </PageContent>
    </PageContainer>
  );
};

export default EntityStructureSelectEntity;
