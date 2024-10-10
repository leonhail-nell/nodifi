export type Section = {
  id: string;
  label: string | null;
  children?: Section[];
};

export type ScrollToSectionDefaults = {
  currentSection?: string | null;
  handleScrollToSection: (index: string) => void;
};
