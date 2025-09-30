import { useNavigate } from 'react-router-dom';
import { EquifaxContent, NavigationBack, PageContainer, PageHeader, PageTitle } from '../../../../components';
import { LenderResultsLogo } from '../../../../constants';
import { useCurrentUser } from '../../../../hooks';

export const EquifaxPage = () => {
  const navigate = useNavigate();
  const { isNodifiCRM } = useCurrentUser();

  return (
    <PageContainer size={'lg'} disableGutters={false}>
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
