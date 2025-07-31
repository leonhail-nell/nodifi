import { Link } from 'react-router-dom';
import { LayoutGrid, NavigationCard, PageContainer, PageContent, PageHeader, PageTitle } from '../components';
import { CRMTools } from '../constants';

export const MyCRMTools = () => {
  return (
    <PageContainer size={'lg'}>
      <PageHeader>
        <PageTitle title="Tools" />
      </PageHeader>
      <PageContent>
        <LayoutGrid columnSpacing={2} rowSpacing={2} breakPoints={{ xs: 12, sm: 6, md: 4 }}>
          {CRMTools.map((option) => (
            <Link to={option.link} key={option.id} onContextMenu={(e) => e.preventDefault()}>
              <NavigationCard
                icon={option.icon}
                type="vertical"
                title={option.label}
                description={option.description}
                sx={{ height: '100%' }}
                data-testid={option.id}
              />
            </Link>
          ))}
        </LayoutGrid>
      </PageContent>
    </PageContainer>
  );
};
export default MyCRMTools;
