export class Chart {
  // Use private fields to encapsulate internal properties
  #chartInstance = null;
  #ctx;
  #config;

  constructor(ctx, config) {
    // Add checks to ensure ctx and config are provided
    if (!ctx) {
      throw new Error("A canvas context (ctx) is required to create a chart.");
    }
    if (!config) {
      throw new Error("A configuration object (config) is required to create a chart.");
    }

    this.#ctx = ctx;
    this.#config = config;
    this.initializeChart();
  }

  initializeChart() {
    // Check if a chart instance already exists and destroy it before creating a new one
    if (this.#chartInstance) {
      this.#chartInstance.destroy();
    }
    // It's generally safer to refer to Chart directly if it's imported or available globally,
    // but window.Chart is fine if you're sure it's a global variable.
    this.#chartInstance = new window.Chart(this.#ctx, this.#config);
  }

  update(mode) {
    if (this.#chartInstance) {
      // Pass the optional mode parameter to the update method
      this.#chartInstance.update(mode);
    }
  }

  destroy() {
    if (this.#chartInstance) {
      this.#chartInstance.destroy();
      this.#chartInstance = null; // Clean up the reference after destroying
    }
  }

  // Optional: Add a getter to safely access the chart instance from outside
  get instance() {
    return this.#chartInstance;
  }
}