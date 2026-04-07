import { AiEnumsFinancialAnalysisSection, TypeOfAiEnumsFinancialAnalysisSection } from '@nodifi/types';
import { useCallback, useMemo } from 'react';
import { Control, UseFormSetValue, useWatch } from 'react-hook-form';
import { useNotifications } from '../../../providers';
import { EditFinancialAnalysisSchemaType } from '../../../schemas';
import { useFeatureAccess } from '../../useFeatureAccess';
import { useValidatedParams } from '../../useValidatedParams';
import { useFinancialAnalysis } from './useFinancialAnalysis';
import { useGenerateFinancialAnalysisCommentary } from './useGenerateFinancialAnalysisCommentary';

const sectionCommentsFieldMap = {
  [AiEnumsFinancialAnalysisSection.Profitability]: 'profitabilityComments',
  [AiEnumsFinancialAnalysisSection.CashFlow]: 'cashFlowComments',
  [AiEnumsFinancialAnalysisSection.FundingAndServicing]: 'fundingAndServicingComments',
  [AiEnumsFinancialAnalysisSection.BusinessValue]: 'businessValue',
} as const satisfies Record<TypeOfAiEnumsFinancialAnalysisSection, keyof EditFinancialAnalysisSchemaType>;

const sectionCanGenerateFieldMap = {
  [AiEnumsFinancialAnalysisSection.Profitability]: 'profitabilityCanGenerateCommentary',
  [AiEnumsFinancialAnalysisSection.CashFlow]: 'cashFlowCanGenerateCommentary',
  [AiEnumsFinancialAnalysisSection.FundingAndServicing]: 'fundingAndServicingCanGenerateCommentary',
  [AiEnumsFinancialAnalysisSection.BusinessValue]: 'businessValueCanGenerateCommentary',
} as const;

export const useFinancialAnalysisCommentary = ({
  section,
  control,
  calculator,
  setValue,
}: {
  section: TypeOfAiEnumsFinancialAnalysisSection;
  control: Control<EditFinancialAnalysisSchemaType>;
  calculator?: string;
  setValue: UseFormSetValue<EditFinancialAnalysisSchemaType>;
}) => {
  const { isAccessible } = useFeatureAccess();
  const { application } = useValidatedParams(['application']);
  const { addNotification } = useNotifications();
  const financialAnalysis = useFinancialAnalysis(application, calculator);
  const {
    mutate: generateCommentary,
    isPending: isGenerating,
    isSuccess: hasGeneratedCommentary,
  } = useGenerateFinancialAnalysisCommentary();

  const commentsField = sectionCommentsFieldMap[section];
  const canGenerateField = sectionCanGenerateFieldMap[section];
  const canGenerateCommentary = financialAnalysis.data?.[canGenerateField] ?? false;

  const currentComments = useWatch({ control, name: commentsField });
  const originalComments = useMemo(
    () => financialAnalysis.data?.[commentsField] ?? '',
    [commentsField, financialAnalysis.data]
  );

  const showUndo = useMemo(
    () => currentComments !== originalComments && hasGeneratedCommentary,
    [originalComments, hasGeneratedCommentary, currentComments]
  );

  const handleUndo = useCallback(() => {
    setValue(commentsField, originalComments ?? '');
  }, [commentsField, originalComments, setValue]);

  const handleGenerate = useCallback(() => {
    generateCommentary(
      { application, calculator, section },
      {
        onSuccess: (data) => {
          setValue(commentsField, data.commentary);
        },
        onError: () =>
          addNotification({
            title: 'Failed to generate commentary',
            severity: 'error',
          }),
      }
    );
  }, [addNotification, application, calculator, commentsField, generateCommentary, section, setValue]);

  return {
    financialAnalysis,
    featureIsEnabled: isAccessible('financialAnalysisCommentary'),
    canGenerateCommentary,
    isGenerating,
    showUndo,
    handleUndo,
    handleGenerate,
  };
};
