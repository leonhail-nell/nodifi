import { ReactElement } from 'react';
import { useNavigate } from 'react-router-dom';
import { GlassGuide, NavigationBack, PageContainer, PageHeader, PageTitle } from '../components';
import { NodifiIntegrations } from '../constants';
import { useEmbed } from '../hooks';

export const GlassGuideFeature = (): ReactElement => {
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

      <GlassGuide />
    </PageContainer>
  );
};
