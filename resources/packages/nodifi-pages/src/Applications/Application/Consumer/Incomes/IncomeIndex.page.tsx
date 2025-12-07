import { Stack, Tab, Tabs, Typography } from '@mui/material';
import { applications as paths } from '@nodifi/paths/shared/applications.paths';
import {
  IncomeContent,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageLoader,
  PageTitle,
  useApplicants,
  useApplicationType,
} from '@nodifi/ui';
import { startCase } from 'lodash';
import { useCallback, useEffect, useMemo, useState } from 'react';
import { Link, useMatch, useNavigate, useParams } from 'react-router';

const IncomeIndex = () => {
  const navigate = useNavigate();
  const { person, application, structure, node } = useParams();
  const isGuarantorRoutes = useMatch('/v2/applications/:application/individual/guarantor/*');
  const { isCommercial, isBusiness, isIndividualForBusiness } = useApplicationType();
  const { data: applicants, isLoading } = useApplicants(application, { useErrorBoundary: true });
  const [tabValue, setCurrentTab] = useState<string | false>(person ?? false);

  const { back, next } = useMemo(() => {
    if (isCommercial) {
      return {
        back: paths.applications.application.commercial.discovery.roleTree.structure.node.details.href(
          application,
          structure,
          node
        ),
        next: paths.applications.application.commercial.discovery.roleTree.structure.node.assetsAndLiabilities.href(
          application,
          structure,
          node
        ),
      };
    }

    if (isBusiness) {
      return {
        back: paths.applications.application.business.entityStructure.roleTree.structure.node.details.href(
          application,
          structure,
          node
        ),
        next: paths.applications.application.business.entityStructure.roleTree.structure.node.assetsAndLiabilities.href(
          application,
          structure,
          node
        ),
      };
    }

    if (isIndividualForBusiness && isGuarantorRoutes) {
      return {
        back: paths.applications.application.individual.guarantor.roleTree.structure.node.details.href(
          application,
          structure,
          node
        ),
        next: paths.applications.application.individual.guarantor.roleTree.structure.node.assetsAndLiabilities.href(
          application,
          structure,
          node
        ),
      };
    }

    return {
      back: paths.applications.application.individual.people.href(application),
      next: paths.applications.application.individual.assetsAndLiabilities.href(application),
    };
  }, [application, structure, node, isCommercial, isBusiness, isGuarantorRoutes, isIndividualForBusiness]);

  const checkApplicantExists = useCallback(
    (person: string | false) => applicants?.find((applicant) => applicant.entity.id === person)?.entity.id ?? false,
    [applicants]
  );

  useEffect(() => {
    if (person) {
      setCurrentTab(person);
    }
  }, [person]);

  if (isLoading) {
    return <PageLoader isLoading />;
  }

  return (
    <PageContainer size={'xl'} disableGutters={false}>
      <PageHeader paddingX={{ xs: 2, sm: 0 }}>
        <PageTitle title="Income" />
      </PageHeader>

      <PageContent height={'auto'} flexGrow={1} spacing={3}>
        {!isCommercial && (
          <Stack
            direction="row"
            justifyContent="space-between"
            sx={{
              borderBottom: 1,
              borderColor: 'divider',
              backgroundColor: 'white',
            }}
          >
            <Tabs value={checkApplicantExists(tabValue)} onChange={(_, value) => setCurrentTab(value)}>
              {applicants?.map((applicant) => (
                <Tab
                  key={applicant.id}
                  label={
                    <Stack alignItems={'self-start'}>
                      <Typography color={'inherit'} textTransform={'capitalize'}>
                        {startCase(applicant.entity.name)}
                      </Typography>
                      {applicant.kind && <Typography color={'inherit'}>{applicant.kind.name}</Typography>}
                    </Stack>
                  }
                  component={Link}
                  to={paths.applications.application.individual.income.person.href(application, applicant.entity.id)}
                  value={applicant.entity.id}
                />
              ))}
            </Tabs>
          </Stack>
        )}

        <IncomeContent />
      </PageContent>

      <PageActions
        primaryAction={{
          text: 'Next',
          onClick: () => navigate(next),
        }}
        tertiaryAction={{
          text: 'Back',
          onClick: () => navigate(back),
        }}
      />
    </PageContainer>
  );
};

export default IncomeIndex;
