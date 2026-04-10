'use strict';

/** ============================ DATA TYPES ============================ */

class Material {
    constructor(name, properties) {
        this.name = name;
        this.properties = properties;
    }
}

class Beam {
    constructor(primarySpan, secondarySpan, material) {
        this.primarySpan = primarySpan;
        this.secondarySpan = secondarySpan;
        this.material = material;
    }
}

/** ============================ MAIN BEAM ANALYSIS ============================ */

class BeamAnalysis {

    getDeflection(beam, load, condition) {

        if (condition === 'two-span-unequal') {
            const analyzer = new BeamAnalysis.analyzer.twoSpanUnequal();

            return {
                beam,
                equation: analyzer.getDeflectionEquation(beam, load)
            };
        }

        // ===== EXISTING SIMPLY SUPPORTED =====
        const L = beam.primarySpan;
        const EI_raw = beam.material.properties.EI;
        const EI = EI_raw / Math.pow(1000, 3);
        const w = load;
        const j2 = parseFloat(document.getElementById('j2').value) || 1;

        return {
            beam,
            equation: function (x) {
                const y = -((w * x) / (24 * EI)) *
                    (Math.pow(L, 3) - 2 * L * Math.pow(x, 2) + Math.pow(x, 3))
                    * j2 * 1000;

                return { x, y };
            }
        };
    }

    getBendingMoment(beam, load, condition) {

        if (condition === 'two-span-unequal') {
            const analyzer = new BeamAnalysis.analyzer.twoSpanUnequal();

            return {
                beam,
                equation: analyzer.getBendingMomentEquation(beam, load)
            };
        }

        // ===== EXISTING SIMPLY SUPPORTED =====
        const L = beam.primarySpan;
        const w = load;

        return {
            beam,
            equation: function (x) {
                const M = ((w * x / 2) * (L - x)) * -1;
                return { x, y: M };
            }
        };
    }

    getShearForce(beam, load, condition) {

        if (condition === 'two-span-unequal') {
            const analyzer = new BeamAnalysis.analyzer.twoSpanUnequal();

            return {
                beam,
                equation: analyzer.getShearForceEquation(beam, load)
            };
        }

        // ===== EXISTING SIMPLY SUPPORTED =====
        const L = beam.primarySpan;
        const w = load;

        return {
            beam,
            equation: function (x) {
                const V = w * ((L / 2) - x);
                return { x, y: V };
            }
        };
    }
}

/** ============================ ANALYZERS ============================ */

BeamAnalysis.analyzer = {};

/** ============================ TWO SPAN UNEQUAL UDL ============================ */

BeamAnalysis.analyzer.twoSpanUnequal = class {

    getSupportMoment(beam, load) {
        const L1 = beam.primarySpan;
        const L2 = beam.secondarySpan;

        return -(load * (Math.pow(L1, 3) + Math.pow(L2, 3))) /
            (8 * (L1 + L2));
    }

    getReactions(beam, load) {
        const L1 = beam.primarySpan;
        const L2 = beam.secondarySpan;

        const MB = this.getSupportMoment(beam, load);

        const R1 = (load * L1 / 2) + (MB / L1);
        const R3 = (load * L2 / 2) + (MB / L2);
        const R2 = load * (L1 + L2) - R1 - R3;

        return { R1, R2, R3, MB };
    }

    getShearForceEquation(beam, load) {
        const L1 = beam.primarySpan;
        const { R1, R2 } = this.getReactions(beam, load);

        return function (x) {

            let V;

            if (x === 0) {
                V = R1;
            }
            else if (x <= L1) {
                V = R1 - (load * x);
            }
            else {
                V = R1 + R2 - (load * x);
            }

            return { x, y: V };
        };
    }

    getBendingMomentEquation(beam, load) {
    const L1 = beam.primarySpan;
    const L2 = beam.secondarySpan;

    const MB = this.getSupportMoment(beam, load);

    const R1 = (load * L1 / 2) + (MB / L1);
    const R2_right = (load * L2 / 2) - (MB / L2);

    return function (x) {

        let M;

        if (x <= L1) {
            M = (R1 * x) - (load * Math.pow(x, 2) / 2);
        } else {
            const x2 = x - L1;

            M = MB
                + (R2_right * x2)
                - (load * Math.pow(x2, 2) / 2);
        }

        return { x, y: M };
    };
}

    getDeflectionEquation(beam, load) {

    const L1 = beam.primarySpan;
    const L2 = beam.secondarySpan;
    const EI_raw = beam.material.properties.EI;
    const EI = EI_raw / Math.pow(1000, 3);
    const j2 = parseFloat(document.getElementById('j2').value) || 1;

    const { R1, R2, MB } = this.getReactions(beam, load);

    // =========================
    // KONSTANTA INTEGRASI
    // =========================
    const C2 = 0;

    const C1 =
        (load * Math.pow(L1, 3)) / 24
        - (R1 * Math.pow(L1, 2)) / 6;

    const C3 =
        C1
        + (R2 * Math.pow(L2, 2)) / 2
        - (load * Math.pow(L2, 3)) / 6;

    const C4 =
        -(
            (R1 * Math.pow(L1, 3)) / 6
            - (load * Math.pow(L1, 4)) / 24
            + C1 * L1
        );

    // =========================
    // FUNCTION DEFLECTION
    // =========================

    return function (x) {

        let y;

        if (x <= L1) {
            // SPAN 1
            y = (
                (R1 * Math.pow(x, 3)) / 6
                - (load * Math.pow(x, 4)) / 24
                + C1 * x
                + C2
            ) / EI;
        } else {
            // SPAN 2
            const x2 = x - L1;

            y = (
                MB * x2
                + (R2 * Math.pow(x2, 3)) / 6
                - (load * Math.pow(x2, 4)) / 24
                + C3 * x2
                + C4
            ) / EI;
        }

        y = y * j2 * 1000 * -1;

        return { x, y };
    };
}
};