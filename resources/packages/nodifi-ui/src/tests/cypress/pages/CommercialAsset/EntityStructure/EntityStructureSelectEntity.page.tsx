import BusinessOutlined from '@mui/icons-material/BusinessOutlined';
import PeopleOutline from '@mui/icons-material/PeopleOutline';
import { Link } from 'react-router-dom';
import {
  LayoutGrid,
  NavigationBack,
  NavigationCard,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
} from '../../../../../components';

type EntityStructureSelectEntityProps = {
  title?: string;
  backButtonProps: {
    label: string;
    to?: string;
  };
};

export const EntityStructureSelectEntity = ({
  title = 'Add Entity',
  backButtonProps,
}: EntityStructureSelectEntityProps) => {
  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader paddingX={2}>
        <NavigationBack label={backButtonProps?.label ?? 'Back'} to={backButtonProps?.to ?? `../`} />
        <PageTitle title={title} />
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
