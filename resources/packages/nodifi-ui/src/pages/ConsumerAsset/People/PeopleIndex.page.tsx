import { useNavigate } from 'react-router-dom';
import { PageActions, PageContent, PeopleContent } from '../../../components';
import { useApplicationType } from '../../../hooks';

export const PeopleIndex = () => {
  const navigate = useNavigate();
  const { isIndividualForBusiness } = useApplicationType();

  return (
    <>
      <PageContent>
        <PeopleContent />
      </PageContent>

      <PageActions
        primaryAction={{
          text: 'Next',
          onClick: () => navigate('../../income'),
        }}
        tertiaryAction={
          isIndividualForBusiness
            ? undefined
            : {
                text: 'Back',
                onClick: () => navigate('../../preferences-and-priorities'),
              }
        }
      />
    </>
  );
};
export default PeopleIndex;
