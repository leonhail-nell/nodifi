import { debounce } from 'lodash';
import { useCallback, useEffect, useMemo, useState } from 'react';
import { useNavigate } from 'react-router-dom';
import {
  NavigationBack,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  SimpleKYCLoadingScreen,
  SimpleKYCNewReportContent,
  Steps,
} from '../../components';
import { LoadingStatus, ReportOptions, TypeOfReportOptions } from '../../constants';
import { useGenerateSimpleKYC, useGetIndividualSimpleKYC, useSimpleKYCSearch, useStepper } from '../../hooks';
import { useSimpleKYCContext } from '../../providers';
import { SimpleKYSearchCData } from '../../types';

type Step = {
  stepName: SimpleKYCNewReportStepsType;
  subtitle: string;
};

export const SimpleKYCNewReportSteps = {
  findSelectABN: 'findSelectABN',
  reviewAndGenerate: 'reviewAndGenerate',
} as const;

export type SimpleKYCNewReportStepsType = keyof typeof SimpleKYCNewReportSteps;

export type SimpleKYCNewReportStepper = {
  [Key in SimpleKYCNewReportStepsType]: Step;
};

export const SimpleKYCNewReport = () => {
  const navigate = useNavigate();
  const [entities, setEntities] = useState<SimpleKYSearchCData[]>([]);
  const [searchTerm, setSearchTerm] = useState('');
  const [changed, setChanged] = useState(false);
  const [reportOption, setReportOption] = useState<TypeOfReportOptions>(ReportOptions.RunFill);
  const [reportStatusPending, setReportStatusPending] = useState(false);
  const [showLoadingScreen, setShowLoadingScreen] = useState(false);

  const generateSimpleKYC = useGenerateSimpleKYC();
  const { setSelectedEntity, setGroupsDialog, selectedEntity } = useSimpleKYCContext();

  const { data, status, isFetching: isSearchFetching } = useSimpleKYCSearch(searchTerm, changed);

  const individualSKYCResponse = useGetIndividualSimpleKYC(String(selectedEntity?.id), reportStatusPending);

  const stepper = useStepper<SimpleKYCNewReportStepper>({
    findSelectABN: {
      stepName: SimpleKYCNewReportSteps.findSelectABN,
      subtitle: 'Find and Select ABN',
    },
    reviewAndGenerate: {
      stepName: SimpleKYCNewReportSteps.reviewAndGenerate,
      subtitle: 'Review and Generate',
    },
  });

  const handleChange = (text: string) => {
    if (text.length > 1) {
      setSearchTerm(text);
      setChanged(true);
    } else {
      setEntities([]);
      setChanged(false);
    }
  };

  const debouncedSearchFieldChange = useMemo(() => debounce(handleChange, 800), []);

  useEffect(() => {
    if (status === LoadingStatus.Loading) return;

    if (data) {
      setEntities(data);
    }

    return () => {
      debouncedSearchFieldChange.cancel();
    };
  }, [status, data, debouncedSearchFieldChange]);

  useEffect(() => {
    if (
      individualSKYCResponse?.data &&
      individualSKYCResponse?.data?.data.status.name === 'Complete' &&
      reportStatusPending
    ) {
      setSelectedEntity(individualSKYCResponse?.data.data);
      setReportStatusPending(false);
      setGroupsDialog(true);
    }
  }, [individualSKYCResponse, reportStatusPending, setSelectedEntity, setGroupsDialog]);

  const handleBlur = useCallback(() => {
    setChanged(false);
  }, []);

  const handleOptionClick = (option: TypeOfReportOptions) => {
    setReportOption(option);
  };

  const handleGenerateSimpleKYC = useCallback(
    async (selectedReport: SimpleKYSearchCData | null) => {
      setShowLoadingScreen(true);

      const payload = {
        abn: selectedReport?.abn ?? '',
        acn: selectedReport?.acn ?? '',
        entity: selectedReport?.entity?.name ?? '',
        source: selectedReport?.source ?? '',
      };

      const response = await generateSimpleKYC.mutateAsync(payload);

      setSelectedEntity(response?.data);
      setReportStatusPending(true);
      setShowLoadingScreen(false);

      if (reportOption === ReportOptions.RunFill) {
        if (response?.data.status.name !== 'Pending') {
          setGroupsDialog(true);
        }
      }

      if (reportOption === ReportOptions.RunReview) {
        navigate(`/simplekyc/tree-view/${response?.data?.id}`);
      }
    },
    [generateSimpleKYC, navigate, reportOption, setSelectedEntity, setGroupsDialog]
  );

  if (reportStatusPending || showLoadingScreen) {
    return <SimpleKYCLoadingScreen />;
  }

  return (
    <PageContainer>
      <PageHeader paddingX={{ xs: 2, sm: 0 }}>
        <NavigationBack
          buttonProps={{ onClick: () => (stepper.isFirst ? navigate(-1) : stepper.goToPrevious()) }}
          label={stepper.isFirst ? 'Reports' : 'Entity Search'}
        />

        <PageTitle
          title="New Simple KYC Report"
          subtitle={stepper.current.subtitle}
          subaction={<Steps index={stepper.index} steps={2} />}
        />
      </PageHeader>

      <PageContent isLoading={isSearchFetching}>
        <SimpleKYCNewReportContent
          stepper={stepper}
          entities={entities}
          onSearchFieldChange={debouncedSearchFieldChange}
          onBlur={handleBlur}
          onGenerateSimpleKYC={handleGenerateSimpleKYC}
          onOptionClick={handleOptionClick}
          reportOption={reportOption}
        />
      </PageContent>
    </PageContainer>
  );
};
