import { ReactElement } from 'react';
import { useNavigate } from 'react-router-dom';
import { GlassGuide as GlassGuideComponent, NavigationBack, PageContainer, PageHeader, PageTitle } from '../components';
import { NodifiIntegrations } from '../constants';
import { useEmbed } from '../hooks';

export const GlassGuide = (): ReactElement => {
  const { isContext } = useEmbed();
  const navigate = useNavigate();

  return (
    <PageContainer size="md">
      <PageHeader>
        <NavigationBack
          label="Tools"
          buttonProps={{ onClick: () => navigate('/tools') }}
          hide={!isContext(NodifiIntegrations.mycrm)}
        />
        <PageTitle title="Glass's Guide" />
      </PageHeader>

      <GlassGuideComponent />
    </PageContainer>
  );
};
